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

namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1SearchEntriesResultAspectFieldValue extends \Google\Model
{
  /**
   * Canonical path of the aspect field. For struct_value, the aspect key:
   * {project_id}.{location}.{aspect_type_id}, followed by @{path} for an aspect
   * on a path of the entry, such as a column.
   *
   * @var string
   */
  public $path;
  /**
   * The retrievable fields of an aspect, keyed by field name, with nested
   * records as structs and arrays as lists.
   *
   * @var array[]
   */
  public $structValue;

  /**
   * Canonical path of the aspect field. For struct_value, the aspect key:
   * {project_id}.{location}.{aspect_type_id}, followed by @{path} for an aspect
   * on a path of the entry, such as a column.
   *
   * @param string $path
   */
  public function setPath($path)
  {
    $this->path = $path;
  }
  /**
   * @return string
   */
  public function getPath()
  {
    return $this->path;
  }
  /**
   * The retrievable fields of an aspect, keyed by field name, with nested
   * records as structs and arrays as lists.
   *
   * @param array[] $structValue
   */
  public function setStructValue($structValue)
  {
    $this->structValue = $structValue;
  }
  /**
   * @return array[]
   */
  public function getStructValue()
  {
    return $this->structValue;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDataplexV1SearchEntriesResultAspectFieldValue::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1SearchEntriesResultAspectFieldValue');
