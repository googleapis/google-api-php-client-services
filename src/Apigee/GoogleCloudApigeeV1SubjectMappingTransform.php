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

namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SubjectMappingTransform extends \Google\Model
{
  /**
   * Defaults to `NONE`.
   */
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  /**
   * No rewrite.
   */
  public const TYPE_NONE = 'NONE';
  /**
   * Substitutes the claim value for `{claim}` in `template_value`.
   */
  public const TYPE_TEMPLATE = 'TEMPLATE';
  /**
   * Applies the RE2 `pattern` and `replacement`.
   */
  public const TYPE_REGEX = 'REGEX';
  /**
   * Optional. `REGEX` only. RE2 pattern.
   *
   * @var string
   */
  public $pattern;
  /**
   * Optional. `REGEX` only. Replacement string.
   *
   * @var string
   */
  public $replacement;
  /**
   * Optional. `TEMPLATE` only, for example `{claim}@salesforce.corp.com`.
   *
   * @var string
   */
  public $templateValue;
  /**
   * Required. The rewrite type.
   *
   * @var string
   */
  public $type;

  /**
   * Optional. `REGEX` only. RE2 pattern.
   *
   * @param string $pattern
   */
  public function setPattern($pattern)
  {
    $this->pattern = $pattern;
  }
  /**
   * @return string
   */
  public function getPattern()
  {
    return $this->pattern;
  }
  /**
   * Optional. `REGEX` only. Replacement string.
   *
   * @param string $replacement
   */
  public function setReplacement($replacement)
  {
    $this->replacement = $replacement;
  }
  /**
   * @return string
   */
  public function getReplacement()
  {
    return $this->replacement;
  }
  /**
   * Optional. `TEMPLATE` only, for example `{claim}@salesforce.corp.com`.
   *
   * @param string $templateValue
   */
  public function setTemplateValue($templateValue)
  {
    $this->templateValue = $templateValue;
  }
  /**
   * @return string
   */
  public function getTemplateValue()
  {
    return $this->templateValue;
  }
  /**
   * Required. The rewrite type.
   *
   * Accepted values: TYPE_UNSPECIFIED, NONE, TEMPLATE, REGEX
   *
   * @param self::TYPE_* $type
   */
  public function setType($type)
  {
    $this->type = $type;
  }
  /**
   * @return self::TYPE_*
   */
  public function getType()
  {
    return $this->type;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudApigeeV1SubjectMappingTransform::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SubjectMappingTransform');
