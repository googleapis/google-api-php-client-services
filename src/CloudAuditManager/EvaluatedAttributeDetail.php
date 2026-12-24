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

class EvaluatedAttributeDetail extends \Google\Model
{
  /**
   * Output only. Unique identifier of the attribute.
   *
   * @var string
   */
  public $attributeId;
  /**
   * Output only. Name or hierarchy of the field that was audited.
   *
   * @var string
   */
  public $auditedField;

  /**
   * Output only. Unique identifier of the attribute.
   *
   * @param string $attributeId
   */
  public function setAttributeId($attributeId)
  {
    $this->attributeId = $attributeId;
  }
  /**
   * @return string
   */
  public function getAttributeId()
  {
    return $this->attributeId;
  }
  /**
   * Output only. Name or hierarchy of the field that was audited.
   *
   * @param string $auditedField
   */
  public function setAuditedField($auditedField)
  {
    $this->auditedField = $auditedField;
  }
  /**
   * @return string
   */
  public function getAuditedField()
  {
    return $this->auditedField;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(EvaluatedAttributeDetail::class, 'Google_Service_CloudAuditManager_EvaluatedAttributeDetail');
