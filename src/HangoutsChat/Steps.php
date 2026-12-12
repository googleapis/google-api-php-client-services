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

namespace Google\Service\HangoutsChat;

class Steps extends \Google\Collection
{
  protected $collection_key = 'steps';
  protected $stepsType = Step::class;
  protected $stepsDataType = 'array';

  /**
   * Required. The list of steps. A message can contain up to 1,000 steps. The
   * combined length of the `title` and `description` of all steps can't exceed
   * 16,000 characters. If the steps exceed this limit, Chat keeps only the most
   * recent steps that fit within the limit and drops the older steps.
   *
   * @param Step[] $steps
   */
  public function setSteps($steps)
  {
    $this->steps = $steps;
  }
  /**
   * @return Step[]
   */
  public function getSteps()
  {
    return $this->steps;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Steps::class, 'Google_Service_HangoutsChat_Steps');
