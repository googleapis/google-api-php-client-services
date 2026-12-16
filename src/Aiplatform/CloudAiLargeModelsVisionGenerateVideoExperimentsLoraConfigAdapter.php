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

class CloudAiLargeModelsVisionGenerateVideoExperimentsLoraConfigAdapter extends \Google\Model
{
  /**
   * Optional checkpoint ID for dynamic LoRA adapters.
   *
   * @var string
   */
  public $checkpointId;
  /**
   * The registered ID of the LoRA adapter (e.g. "lora_xxx").
   *
   * @var string
   */
  public $id;
  /**
   * Internal field populated after validation: resolved TFHub path.
   *
   * @var string
   */
  public $resolvedPath;
  /**
   * The blending scale/weight of the LoRA adapter. Must be in the range (0.0,
   * 2.0]. Default is 1.0.
   *
   * @var float
   */
  public $weight;

  /**
   * Optional checkpoint ID for dynamic LoRA adapters.
   *
   * @param string $checkpointId
   */
  public function setCheckpointId($checkpointId)
  {
    $this->checkpointId = $checkpointId;
  }
  /**
   * @return string
   */
  public function getCheckpointId()
  {
    return $this->checkpointId;
  }
  /**
   * The registered ID of the LoRA adapter (e.g. "lora_xxx").
   *
   * @param string $id
   */
  public function setId($id)
  {
    $this->id = $id;
  }
  /**
   * @return string
   */
  public function getId()
  {
    return $this->id;
  }
  /**
   * Internal field populated after validation: resolved TFHub path.
   *
   * @param string $resolvedPath
   */
  public function setResolvedPath($resolvedPath)
  {
    $this->resolvedPath = $resolvedPath;
  }
  /**
   * @return string
   */
  public function getResolvedPath()
  {
    return $this->resolvedPath;
  }
  /**
   * The blending scale/weight of the LoRA adapter. Must be in the range (0.0,
   * 2.0]. Default is 1.0.
   *
   * @param float $weight
   */
  public function setWeight($weight)
  {
    $this->weight = $weight;
  }
  /**
   * @return float
   */
  public function getWeight()
  {
    return $this->weight;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(CloudAiLargeModelsVisionGenerateVideoExperimentsLoraConfigAdapter::class, 'Google_Service_Aiplatform_CloudAiLargeModelsVisionGenerateVideoExperimentsLoraConfigAdapter');
