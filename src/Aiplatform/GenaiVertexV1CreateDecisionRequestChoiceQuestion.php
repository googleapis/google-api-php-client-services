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

class GenaiVertexV1CreateDecisionRequestChoiceQuestion extends \Google\Model
{
  /**
   * Required. Mutually exclusive options to choose from (between 2 and 255
   * options), mapping option ID to optional description or rubric criteria.
   * Option IDs must be non-empty with no control characters or leading/trailing
   * whitespace.
   *
   * @var string[]
   */
  public $criteria;

  /**
   * Required. Mutually exclusive options to choose from (between 2 and 255
   * options), mapping option ID to optional description or rubric criteria.
   * Option IDs must be non-empty with no control characters or leading/trailing
   * whitespace.
   *
   * @param string[] $criteria
   */
  public function setCriteria($criteria)
  {
    $this->criteria = $criteria;
  }
  /**
   * @return string[]
   */
  public function getCriteria()
  {
    return $this->criteria;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GenaiVertexV1CreateDecisionRequestChoiceQuestion::class, 'Google_Service_Aiplatform_GenaiVertexV1CreateDecisionRequestChoiceQuestion');
