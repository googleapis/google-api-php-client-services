<?php
/*
 * Copyright 2014 Google Inc.
 *
 * Licensed under the Apache License, Version 2.0 (the "License"); you may not
 * use this file except in compliance with the License. You may obtain a copy of
 * the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS, WITHOUT
 * WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied. See the
 * License for the specific language governing permissions and limitations under
 * the License.
 */

namespace Google\Service\Dataform;

class GraphLabel extends \Google\Collection
{
  protected $collection_key = 'synonyms';
  /**
   * If true, expose all source columns as fields.
   *
   * @var bool
   */
  public $allColumns;
  /**
   * Human-readable description of the label.
   *
   * @var string
   */
  public $description;
  /**
   * Columns to exclude when all_columns is true.
   *
   * @var string[]
   */
  public $excludedColumns;
  protected $fieldsType = GraphField::class;
  protected $fieldsDataType = 'array';
  /**
   * Whether this is the default label for its container.
   *
   * @var bool
   */
  public $isDefault;
  /**
   * Label name.
   *
   * @var string
   */
  public $labelName;
  /**
   * Alternative names for the label.
   *
   * @var string[]
   */
  public $synonyms;

  /**
   * If true, expose all source columns as fields.
   *
   * @param bool $allColumns
   */
  public function setAllColumns($allColumns)
  {
    $this->allColumns = $allColumns;
  }
  /**
   * @return bool
   */
  public function getAllColumns()
  {
    return $this->allColumns;
  }
  /**
   * Human-readable description of the label.
   *
   * @param string $description
   */
  public function setDescription($description)
  {
    $this->description = $description;
  }
  /**
   * @return string
   */
  public function getDescription()
  {
    return $this->description;
  }
  /**
   * Columns to exclude when all_columns is true.
   *
   * @param string[] $excludedColumns
   */
  public function setExcludedColumns($excludedColumns)
  {
    $this->excludedColumns = $excludedColumns;
  }
  /**
   * @return string[]
   */
  public function getExcludedColumns()
  {
    return $this->excludedColumns;
  }
  /**
   * Fields exposed by this label.
   *
   * @param GraphField[] $fields
   */
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  /**
   * @return GraphField[]
   */
  public function getFields()
  {
    return $this->fields;
  }
  /**
   * Whether this is the default label for its container.
   *
   * @param bool $isDefault
   */
  public function setIsDefault($isDefault)
  {
    $this->isDefault = $isDefault;
  }
  /**
   * @return bool
   */
  public function getIsDefault()
  {
    return $this->isDefault;
  }
  /**
   * Label name.
   *
   * @param string $labelName
   */
  public function setLabelName($labelName)
  {
    $this->labelName = $labelName;
  }
  /**
   * @return string
   */
  public function getLabelName()
  {
    return $this->labelName;
  }
  /**
   * Alternative names for the label.
   *
   * @param string[] $synonyms
   */
  public function setSynonyms($synonyms)
  {
    $this->synonyms = $synonyms;
  }
  /**
   * @return string[]
   */
  public function getSynonyms()
  {
    return $this->synonyms;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GraphLabel::class, 'Google_Service_Dataform_GraphLabel');
