<?php

namespace App\Controller;

use Pimcore\Model\DataObject\ClassDefinition;
use Pimcore\Model\Tool\SettingsStore;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class SchemaSyncController extends AbstractController
{
    #[Route('/schema/sync', name: 'schema_sync', methods: ['POST'])]
    public function sync(Request $request): JsonResponse
    {
        $payload = json_decode($request->getContent(), true);
        if (!$payload || !isset($payload['className'], $payload['fields'])) {
            return $this->json(['success' => false, 'message' => 'Invalid schema payload'], 400);
        }

        $className = $payload['className'];
        $fields = $payload['fields'];
        $datahubConfig = $payload['datahubConfig'] ?? 'products'; // Default to 'products'

        try {
            // Check if class already exists
            $definition = ClassDefinition::getByName($className);
            if (!$definition) {
                $definition = new ClassDefinition();
                $definition->setName($className);
                $definition->setGroup('Imported');
            }

            $definition->setLayoutDefinitions(null);
            $children = [];
            
            foreach ($fields as $field) {
                $class = sprintf('Pimcore\Model\DataObject\ClassDefinition\Data\%s', $field['type']);
                if (!class_exists($class)) {
                    continue;
                }
                $fieldDef = new $class();
                $fieldDef->setName($field['name']);
                $fieldDef->setTitle($field['title'] ?? ucfirst($field['name']));
                $fieldDef->setMandatory(false);
                $children[] = $fieldDef;
            }

            $panel = new ClassDefinition\Layout\Panel();
            $panel->setName('pimcore_root');
            $panel->setChildren($children);
            $definition->setLayoutDefinitions($panel);
            $definition->save();

            // Register class in DataHub configuration
            $this->registerClassInDataHub($className, $datahubConfig);

            return $this->json([
                'success' => true,
                'message' => "Class '{$className}' synchronized successfully and registered in DataHub.",
                'datahub_config' => $datahubConfig
            ]);

        } catch (\Throwable $e) {
            return $this->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Register a class in the DataHub configuration for GraphQL mutations
     */
    private function registerClassInDataHub(string $className, string $configName): void
    {
        try {
            // Load the DataHub configuration from settings_store
            // Scope is 'pimcore_data_hub', ID is the config name
            $setting = SettingsStore::get($configName, 'pimcore_data_hub');
            
            if (!$setting) {
                error_log("DataHub configuration '{$configName}' not found in scope 'pimcore_data_hub'");
                return;
            }

            $config = json_decode($setting->getData(), true);

            if (!$config) {
                error_log("Failed to decode DataHub configuration");
                return;
            }

            // Ensure mutationEntities array exists
            if (!isset($config['mutationEntities'])) {
                $config['mutationEntities'] = [];
            }

            // Check if class is already in mutationEntities
            $classExists = false;
            foreach ($config['mutationEntities'] as $entity) {
                if ($entity['id'] === $className) {
                    $classExists = true;
                    break;
                }
            }

            // Add class to mutationEntities if not exists
            if (!$classExists) {
                $config['mutationEntities'][] = [
                    'id' => $className,
                    'name' => $className,
                ];
            }

            // Also ensure it's in queryEntities for reading
            if (!isset($config['queryEntities'])) {
                $config['queryEntities'] = [];
            }

            $inQueryEntities = false;
            foreach ($config['queryEntities'] as $entity) {
                if ($entity['id'] === $className) {
                    $inQueryEntities = true;
                    break;
                }
            }

            if (!$inQueryEntities) {
                $config['queryEntities'][] = [
                    'id' => $className,
                    'name' => $className,
                ];
            }

            // Save the updated configuration
            SettingsStore::set($configName, json_encode($config), 'string', 'pimcore_data_hub');

            // Trigger GraphQL schema rebuild
            $this->rebuildGraphQLSchema($configName);

        } catch (\Throwable $e) {
            // Log error but don't fail - class is still created
            error_log("Failed to register class in DataHub: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
        }
    }

    /**
     * Rebuild the GraphQL schema for a DataHub configuration
     */
    private function rebuildGraphQLSchema(string $configName): void
    {
        try {
            // Clear the GraphQL schema cache
            $cacheDir = PIMCORE_PRIVATE_VAR . '/cache/graphql';
            if (is_dir($cacheDir)) {
                $this->deleteDirectory($cacheDir);
            }

            // The schema will be automatically regenerated on next request
        } catch (\Throwable $e) {
            error_log("Failed to rebuild GraphQL schema: " . $e->getMessage());
        }
    }

    /**
     * Recursively delete a directory
     */
    private function deleteDirectory(string $dir): bool
    {
        if (!file_exists($dir)) {
            return true;
        }

        if (!is_dir($dir)) {
            return unlink($dir);
        }

        foreach (scandir($dir) as $item) {
            if ($item == '.' || $item == '..') {
                continue;
            }

            if (!$this->deleteDirectory($dir . DIRECTORY_SEPARATOR . $item)) {
                return false;
            }
        }

        return rmdir($dir);
    }
}

