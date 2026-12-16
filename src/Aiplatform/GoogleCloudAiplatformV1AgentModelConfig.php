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

class GoogleCloudAiplatformV1AgentModelConfig extends \Google\Model
{
  /**
   * Optional. Publisher model resource name (an
   * `aiplatform.googleapis.com/PublisherModel`) of the form
   * "publishers/{publisher}/models/{model}", e.g.
   * "publishers/anthropic/models/claude-opus-4-8" or
   * "publishers/google/models/gemini-3-flash". Empty means the agent's default
   * gemini model.
   *
   * @var string
   */
  public $model;

  /**
   * Optional. Publisher model resource name (an
   * `aiplatform.googleapis.com/PublisherModel`) of the form
   * "publishers/{publisher}/models/{model}", e.g.
   * "publishers/anthropic/models/claude-opus-4-8" or
   * "publishers/google/models/gemini-3-flash". Empty means the agent's default
   * gemini model.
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
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudAiplatformV1AgentModelConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1AgentModelConfig');
