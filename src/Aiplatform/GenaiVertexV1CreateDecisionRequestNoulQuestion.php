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

class GenaiVertexV1CreateDecisionRequestNoulQuestion extends \Google\Model
{
  protected $criteriaType = GenaiVertexV1CreateDecisionRequestNoulQuestionCriteria::class;
  protected $criteriaDataType = '';

  /**
   * Optional. Optional criteria for the `true` and `false` outcomes.
   *
   * @param GenaiVertexV1CreateDecisionRequestNoulQuestionCriteria $criteria
   */
  public function setCriteria(GenaiVertexV1CreateDecisionRequestNoulQuestionCriteria $criteria)
  {
    $this->criteria = $criteria;
  }
  /**
   * @return GenaiVertexV1CreateDecisionRequestNoulQuestionCriteria
   */
  public function getCriteria()
  {
    return $this->criteria;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GenaiVertexV1CreateDecisionRequestNoulQuestion::class, 'Google_Service_Aiplatform_GenaiVertexV1CreateDecisionRequestNoulQuestion');
