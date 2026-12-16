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

namespace Google\Service\Weather;

class SafetyRecommendation extends \Google\Model
{
  /**
   * A directive to the user. Please note that while this field should be
   * localized, it is not guaranteed that it will be.
   *
   * @var string
   */
  public $directive;
  /**
   * An optional subtext for the directive, which may contain additional context
   * for the user. Please note that while this field should be localized, it is
   * not guaranteed that it will be.
   *
   * @var string
   */
  public $subtext;

  /**
   * A directive to the user. Please note that while this field should be
   * localized, it is not guaranteed that it will be.
   *
   * @param string $directive
   */
  public function setDirective($directive)
  {
    $this->directive = $directive;
  }
  /**
   * @return string
   */
  public function getDirective()
  {
    return $this->directive;
  }
  /**
   * An optional subtext for the directive, which may contain additional context
   * for the user. Please note that while this field should be localized, it is
   * not guaranteed that it will be.
   *
   * @param string $subtext
   */
  public function setSubtext($subtext)
  {
    $this->subtext = $subtext;
  }
  /**
   * @return string
   */
  public function getSubtext()
  {
    return $this->subtext;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(SafetyRecommendation::class, 'Google_Service_Weather_SafetyRecommendation');
