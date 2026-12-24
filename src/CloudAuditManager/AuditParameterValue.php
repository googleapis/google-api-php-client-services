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

namespace Google\Service\CloudAuditManager;

class AuditParameterValue extends \Google\Model
{
  /**
   * Output only. A boolean value.
   *
   * @var bool
   */
  public $boolValue;
  /**
   * Output only. A numeric value.
   *
   * @var 
   */
  public $numberValue;
  protected $oneofValueType = AuditParameter::class;
  protected $oneofValueDataType = '';
  protected $stringListValueType = AuditStringList::class;
  protected $stringListValueDataType = '';
  /**
   * Output only. A string value.
   *
   * @var string
   */
  public $stringValue;

  /**
   * Output only. A boolean value.
   *
   * @param bool $boolValue
   */
  public function setBoolValue($boolValue)
  {
    $this->boolValue = $boolValue;
  }
  /**
   * @return bool
   */
  public function getBoolValue()
  {
    return $this->boolValue;
  }
  public function setNumberValue($numberValue)
  {
    $this->numberValue = $numberValue;
  }
  public function getNumberValue()
  {
    return $this->numberValue;
  }
  /**
   * Output only. A nested parameter, used when the value is one of several
   * named options.
   *
   * @param AuditParameter $oneofValue
   */
  public function setOneofValue(AuditParameter $oneofValue)
  {
    $this->oneofValue = $oneofValue;
  }
  /**
   * @return AuditParameter
   */
  public function getOneofValue()
  {
    return $this->oneofValue;
  }
  /**
   * Output only. A list of string values.
   *
   * @param AuditStringList $stringListValue
   */
  public function setStringListValue(AuditStringList $stringListValue)
  {
    $this->stringListValue = $stringListValue;
  }
  /**
   * @return AuditStringList
   */
  public function getStringListValue()
  {
    return $this->stringListValue;
  }
  /**
   * Output only. A string value.
   *
   * @param string $stringValue
   */
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  /**
   * @return string
   */
  public function getStringValue()
  {
    return $this->stringValue;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(AuditParameterValue::class, 'Google_Service_CloudAuditManager_AuditParameterValue');
