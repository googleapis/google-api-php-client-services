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

class GenaiVertexV1CreateDecisionRequest extends \Google\Collection
{
  protected $collection_key = 'input';
  protected $inputType = GenaiVertexV1Content::class;
  protected $inputDataType = 'array';
  /**
   * Required. The name of the `Model` to use for evaluating the decisions.
   * Format: `models/{model}`.
   *
   * @var string
   */
  public $model;
  protected $questionsType = GenaiVertexV1CreateDecisionRequestQuestion::class;
  protected $questionsDataType = 'map';

  /**
   * Required. Shared input prefix evaluated once across all decision questions.
   *
   * @param GenaiVertexV1Content[] $input
   */
  public function setInput($input)
  {
    $this->input = $input;
  }
  /**
   * @return GenaiVertexV1Content[]
   */
  public function getInput()
  {
    return $this->input;
  }
  /**
   * Required. The name of the `Model` to use for evaluating the decisions.
   * Format: `models/{model}`.
   *
   * @param string $model
   */
  public function setModel($model)
  {
    $this->model = $model;
  }
  /**
   * @return string
   */
  public function getModel()
  {
    return $this->model;
  }
  /**
   * Required. The decision questions to evaluate, keyed by caller-defined
   * unique question identifiers (at least 1 question).
   *
   * @param GenaiVertexV1CreateDecisionRequestQuestion[] $questions
   */
  public function setQuestions($questions)
  {
    $this->questions = $questions;
  }
  /**
   * @return GenaiVertexV1CreateDecisionRequestQuestion[]
   */
  public function getQuestions()
  {
    return $this->questions;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GenaiVertexV1CreateDecisionRequest::class, 'Google_Service_Aiplatform_GenaiVertexV1CreateDecisionRequest');
