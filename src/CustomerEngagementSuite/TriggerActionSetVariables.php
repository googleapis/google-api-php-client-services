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

namespace Google\Service\CustomerEngagementSuite;

class TriggerActionSetVariables extends \Google\Model
{
  /**
   * Required. The session variables to set, as a map from variable name to
   * value. Existing variables with the same name are overwritten.
   *
   * @var array[]
   */
  public $variables;

  /**
   * Required. The session variables to set, as a map from variable name to
   * value. Existing variables with the same name are overwritten.
   *
   * @param array[] $variables
   */
  public function setVariables($variables)
  {
    $this->variables = $variables;
  }
  /**
   * @return array[]
   */
  public function getVariables()
  {
    return $this->variables;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(TriggerActionSetVariables::class, 'Google_Service_CustomerEngagementSuite_TriggerActionSetVariables');
