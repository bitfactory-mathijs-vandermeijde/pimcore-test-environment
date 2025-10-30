<?php

/**
 * Inheritance: no
 * Variants: no
 *
 * Fields Summary:
 * - productName [input]
 * - quantity [numeric]
 * - supplierCode [input]
 * - warehouseLocation [input]
 * - inStock [numeric]
 */

return \Pimcore\Model\DataObject\ClassDefinition::__set_state(array(
   'dao' => NULL,
   'id' => '6',
   'name' => 'Product',
   'title' => '',
   'description' => '',
   'creationDate' => NULL,
   'modificationDate' => 1761826492,
   'userOwner' => NULL,
   'userModification' => NULL,
   'parentClass' => '',
   'implementsInterfaces' => NULL,
   'listingParentClass' => '',
   'useTraits' => '',
   'listingUseTraits' => '',
   'encryption' => false,
   'encryptedTables' => 
  array (
  ),
   'allowInherit' => false,
   'allowVariants' => false,
   'showVariants' => false,
   'layoutDefinitions' => 
  \Pimcore\Model\DataObject\ClassDefinition\Layout\Panel::__set_state(array(
     'name' => 'pimcore_root',
     'type' => NULL,
     'region' => NULL,
     'title' => NULL,
     'width' => 0,
     'height' => 0,
     'collapsible' => false,
     'collapsed' => false,
     'bodyStyle' => NULL,
     'datatype' => 'layout',
     'children' => 
    array (
      0 => 
      \Pimcore\Model\DataObject\ClassDefinition\Data\Input::__set_state(array(
         'name' => 'productName',
         'title' => 'Product Name',
         'tooltip' => NULL,
         'mandatory' => false,
         'noteditable' => false,
         'index' => false,
         'locked' => false,
         'style' => NULL,
         'permissions' => NULL,
         'fieldtype' => '',
         'relationType' => false,
         'invisible' => false,
         'visibleGridView' => true,
         'visibleSearch' => true,
         'blockedVarsForExport' => 
        array (
        ),
         'defaultValue' => NULL,
         'columnLength' => 190,
         'regex' => '',
         'regexFlags' => 
        array (
        ),
         'unique' => false,
         'showCharCount' => false,
         'width' => NULL,
         'defaultValueGenerator' => '',
      )),
      1 => 
      \Pimcore\Model\DataObject\ClassDefinition\Data\Numeric::__set_state(array(
         'name' => 'quantity',
         'title' => 'Quantity',
         'tooltip' => NULL,
         'mandatory' => false,
         'noteditable' => false,
         'index' => false,
         'locked' => false,
         'style' => NULL,
         'permissions' => NULL,
         'fieldtype' => '',
         'relationType' => false,
         'invisible' => false,
         'visibleGridView' => true,
         'visibleSearch' => true,
         'blockedVarsForExport' => 
        array (
        ),
         'defaultValue' => NULL,
         'integer' => false,
         'unsigned' => false,
         'minValue' => NULL,
         'maxValue' => NULL,
         'unique' => false,
         'decimalSize' => NULL,
         'decimalPrecision' => NULL,
         'width' => NULL,
         'defaultValueGenerator' => '',
      )),
      2 => 
      \Pimcore\Model\DataObject\ClassDefinition\Data\Input::__set_state(array(
         'name' => 'supplierCode',
         'title' => 'Supplier Code',
         'tooltip' => NULL,
         'mandatory' => false,
         'noteditable' => false,
         'index' => false,
         'locked' => false,
         'style' => NULL,
         'permissions' => NULL,
         'fieldtype' => '',
         'relationType' => false,
         'invisible' => false,
         'visibleGridView' => true,
         'visibleSearch' => true,
         'blockedVarsForExport' => 
        array (
        ),
         'defaultValue' => NULL,
         'columnLength' => 190,
         'regex' => '',
         'regexFlags' => 
        array (
        ),
         'unique' => false,
         'showCharCount' => false,
         'width' => NULL,
         'defaultValueGenerator' => '',
      )),
      3 => 
      \Pimcore\Model\DataObject\ClassDefinition\Data\Input::__set_state(array(
         'name' => 'warehouseLocation',
         'title' => 'Warehouse Location',
         'tooltip' => NULL,
         'mandatory' => false,
         'noteditable' => false,
         'index' => false,
         'locked' => false,
         'style' => NULL,
         'permissions' => NULL,
         'fieldtype' => '',
         'relationType' => false,
         'invisible' => false,
         'visibleGridView' => true,
         'visibleSearch' => true,
         'blockedVarsForExport' => 
        array (
        ),
         'defaultValue' => NULL,
         'columnLength' => 190,
         'regex' => '',
         'regexFlags' => 
        array (
        ),
         'unique' => false,
         'showCharCount' => false,
         'width' => NULL,
         'defaultValueGenerator' => '',
      )),
      4 => 
      \Pimcore\Model\DataObject\ClassDefinition\Data\Numeric::__set_state(array(
         'name' => 'inStock',
         'title' => 'In Stock',
         'tooltip' => NULL,
         'mandatory' => false,
         'noteditable' => false,
         'index' => false,
         'locked' => false,
         'style' => NULL,
         'permissions' => NULL,
         'fieldtype' => '',
         'relationType' => false,
         'invisible' => false,
         'visibleGridView' => true,
         'visibleSearch' => true,
         'blockedVarsForExport' => 
        array (
        ),
         'defaultValue' => NULL,
         'integer' => false,
         'unsigned' => false,
         'minValue' => NULL,
         'maxValue' => NULL,
         'unique' => false,
         'decimalSize' => NULL,
         'decimalPrecision' => NULL,
         'width' => NULL,
         'defaultValueGenerator' => '',
      )),
    ),
     'locked' => false,
     'blockedVarsForExport' => 
    array (
    ),
     'fieldtype' => 'panel',
     'layout' => NULL,
     'border' => false,
     'icon' => NULL,
     'labelWidth' => 100,
     'labelAlign' => 'left',
  )),
   'icon' => NULL,
   'group' => 'Imported',
   'showAppLoggerTab' => false,
   'linkGeneratorReference' => NULL,
   'previewGeneratorReference' => NULL,
   'compositeIndices' => 
  array (
  ),
   'showFieldLookup' => false,
   'propertyVisibility' => 
  array (
    'grid' => 
    array (
      'id' => true,
      'path' => true,
      'published' => true,
      'modificationDate' => true,
      'creationDate' => true,
    ),
    'search' => 
    array (
      'id' => true,
      'path' => true,
      'published' => true,
      'modificationDate' => true,
      'creationDate' => true,
    ),
  ),
   'enableGridLocking' => false,
   'deletedDataComponents' => 
  array (
    0 => 
    \Pimcore\Model\DataObject\ClassDefinition\Data\Input::__set_state(array(
       'name' => 'productName',
       'title' => 'ProductName',
       'tooltip' => NULL,
       'mandatory' => false,
       'noteditable' => false,
       'index' => false,
       'locked' => false,
       'style' => NULL,
       'permissions' => NULL,
       'fieldtype' => '',
       'relationType' => false,
       'invisible' => false,
       'visibleGridView' => true,
       'visibleSearch' => true,
       'blockedVarsForExport' => 
      array (
      ),
       'defaultValue' => NULL,
       'columnLength' => 190,
       'regex' => '',
       'regexFlags' => 
      array (
      ),
       'unique' => false,
       'showCharCount' => false,
       'width' => NULL,
       'defaultValueGenerator' => '',
    )),
    1 => 
    \Pimcore\Model\DataObject\ClassDefinition\Data\Numeric::__set_state(array(
       'name' => 'quantity',
       'title' => 'Quantity',
       'tooltip' => NULL,
       'mandatory' => false,
       'noteditable' => false,
       'index' => false,
       'locked' => false,
       'style' => NULL,
       'permissions' => NULL,
       'fieldtype' => '',
       'relationType' => false,
       'invisible' => false,
       'visibleGridView' => true,
       'visibleSearch' => true,
       'blockedVarsForExport' => 
      array (
      ),
       'defaultValue' => NULL,
       'integer' => false,
       'unsigned' => false,
       'minValue' => NULL,
       'maxValue' => NULL,
       'unique' => false,
       'decimalSize' => NULL,
       'decimalPrecision' => NULL,
       'width' => NULL,
       'defaultValueGenerator' => '',
    )),
    2 => 
    \Pimcore\Model\DataObject\ClassDefinition\Data\Input::__set_state(array(
       'name' => 'supplierCode',
       'title' => 'SupplierCode',
       'tooltip' => NULL,
       'mandatory' => false,
       'noteditable' => false,
       'index' => false,
       'locked' => false,
       'style' => NULL,
       'permissions' => NULL,
       'fieldtype' => '',
       'relationType' => false,
       'invisible' => false,
       'visibleGridView' => true,
       'visibleSearch' => true,
       'blockedVarsForExport' => 
      array (
      ),
       'defaultValue' => NULL,
       'columnLength' => 190,
       'regex' => '',
       'regexFlags' => 
      array (
      ),
       'unique' => false,
       'showCharCount' => false,
       'width' => NULL,
       'defaultValueGenerator' => '',
    )),
    3 => 
    \Pimcore\Model\DataObject\ClassDefinition\Data\Input::__set_state(array(
       'name' => 'warehouseLocation',
       'title' => 'WarehouseLocation',
       'tooltip' => NULL,
       'mandatory' => false,
       'noteditable' => false,
       'index' => false,
       'locked' => false,
       'style' => NULL,
       'permissions' => NULL,
       'fieldtype' => '',
       'relationType' => false,
       'invisible' => false,
       'visibleGridView' => true,
       'visibleSearch' => true,
       'blockedVarsForExport' => 
      array (
      ),
       'defaultValue' => NULL,
       'columnLength' => 190,
       'regex' => '',
       'regexFlags' => 
      array (
      ),
       'unique' => false,
       'showCharCount' => false,
       'width' => NULL,
       'defaultValueGenerator' => '',
    )),
    4 => 
    \Pimcore\Model\DataObject\ClassDefinition\Data\Checkbox::__set_state(array(
       'name' => 'inStock',
       'title' => 'InStock',
       'tooltip' => NULL,
       'mandatory' => false,
       'noteditable' => false,
       'index' => false,
       'locked' => false,
       'style' => NULL,
       'permissions' => NULL,
       'fieldtype' => '',
       'relationType' => false,
       'invisible' => false,
       'visibleGridView' => true,
       'visibleSearch' => true,
       'blockedVarsForExport' => 
      array (
      ),
       'defaultValue' => NULL,
       'defaultValueGenerator' => '',
    )),
  ),
   'blockedVarsForExport' => 
  array (
  ),
   'fieldDefinitionsCache' => 
  array (
  ),
   'activeDispatchingEvents' => 
  array (
  ),
));
