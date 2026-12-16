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

namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CustomDetectorConfigFilter extends \Google\Model
{
  /**
   * Unspecified data type.
   */
  public const DATA_TYPE_DATA_TYPE_UNSPECIFIED = 'DATA_TYPE_UNSPECIFIED';
  /**
   * Compare as strings.
   */
  public const DATA_TYPE_STRING = 'STRING';
  /**
   * Compare as numbers.
   */
  public const DATA_TYPE_NUMBER = 'NUMBER';
  /**
   * Compare as booleans.
   */
  public const DATA_TYPE_BOOL = 'BOOL';
  /**
   * Optional. How to interpret the field and value. Required for TOOL_CALL_ARGS
   * and TOOL_CALL_RESPONSE, whose underlying values are untyped; must be unset
   * for every other field type, whose type the field itself determines.
   *
   * @var string
   */
  public $dataType;
  protected $fieldType = GoogleCloudAiplatformV1CustomDetectorConfigFilterField::class;
  protected $fieldDataType = '';
  protected $operationType = GoogleCloudAiplatformV1CustomDetectorConfigFilterOperation::class;
  protected $operationDataType = '';
  protected $valueType = GoogleCloudAiplatformV1CustomDetectorConfigFilterValue::class;
  protected $valueDataType = '';

  /**
   * Optional. How to interpret the field and value. Required for TOOL_CALL_ARGS
   * and TOOL_CALL_RESPONSE, whose underlying values are untyped; must be unset
   * for every other field type, whose type the field itself determines.
   *
   * Accepted values: DATA_TYPE_UNSPECIFIED, STRING, NUMBER, BOOL
   *
   * @param self::DATA_TYPE_* $dataType
   */
  public function setDataType($dataType)
  {
    $this->dataType = $dataType;
  }
  /**
   * @return self::DATA_TYPE_*
   */
  public function getDataType()
  {
    return $this->dataType;
  }
  /**
   * Required. What the filter observes.
   *
   * @param GoogleCloudAiplatformV1CustomDetectorConfigFilterField $field
   */
  public function setField(GoogleCloudAiplatformV1CustomDetectorConfigFilterField $field)
  {
    $this->field = $field;
  }
  /**
   * @return GoogleCloudAiplatformV1CustomDetectorConfigFilterField
   */
  public function getField()
  {
    return $this->field;
  }
  /**
   * Required. How `field` is compared against `value`.
   *
   * @param GoogleCloudAiplatformV1CustomDetectorConfigFilterOperation $operation
   */
  public function setOperation(GoogleCloudAiplatformV1CustomDetectorConfigFilterOperation $operation)
  {
    $this->operation = $operation;
  }
  /**
   * @return GoogleCloudAiplatformV1CustomDetectorConfigFilterOperation
   */
  public function getOperation()
  {
    return $this->operation;
  }
  /**
   * Required. The literal compared against `field`.
   *
   * @param GoogleCloudAiplatformV1CustomDetectorConfigFilterValue $value
   */
  public function setValue(GoogleCloudAiplatformV1CustomDetectorConfigFilterValue $value)
  {
    $this->value = $value;
  }
  /**
   * @return GoogleCloudAiplatformV1CustomDetectorConfigFilterValue
   */
  public function getValue()
  {
    return $this->value;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudAiplatformV1CustomDetectorConfigFilter::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CustomDetectorConfigFilter');
