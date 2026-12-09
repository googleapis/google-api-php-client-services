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

namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1WidgetConfigUiSettingsModelConfigInfoVirtualModel extends \Google\Model
{
  protected $modelType = GoogleCloudDiscoveryengineV1WidgetConfigUiSettingsModelConfigInfoResolvedModel::class;
  protected $modelDataType = '';
  /**
   * Output only. The `ModelSelectionMode` enum value name to pass on Sobi Task
   * API requests when this virtual entry is selected (e.g. `GEMINI_FLASH_NEXT`,
   * `GEMINI_PRO_NEXT`). Valid values are the enum value names of
   * `TaskSpec.ModelConfig.ModelSelectionMode` in the Sobi TaskService API .
   * Clients should ignore virtual models whose `sobi_model_selection_mode` is
   * unrecognized.
   *
   * @var string
   */
  public $sobiModelSelectionMode;
  /**
   * Output only. The concrete `model_id` from `resolved_models` that the client
   * sends as the task's model when this virtual entry is selected.
   *
   * @var string
   */
  public $targetModelId;

  /**
   * Output only. Display metadata and virtual identifier of the model (e.g.
   * `gemini-flash-next`, `gemini-pro-next`).
   *
   * @param GoogleCloudDiscoveryengineV1WidgetConfigUiSettingsModelConfigInfoResolvedModel $model
   */
  public function setModel(GoogleCloudDiscoveryengineV1WidgetConfigUiSettingsModelConfigInfoResolvedModel $model)
  {
    $this->model = $model;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1WidgetConfigUiSettingsModelConfigInfoResolvedModel
   */
  public function getModel()
  {
    return $this->model;
  }
  /**
   * Output only. The `ModelSelectionMode` enum value name to pass on Sobi Task
   * API requests when this virtual entry is selected (e.g. `GEMINI_FLASH_NEXT`,
   * `GEMINI_PRO_NEXT`). Valid values are the enum value names of
   * `TaskSpec.ModelConfig.ModelSelectionMode` in the Sobi TaskService API .
   * Clients should ignore virtual models whose `sobi_model_selection_mode` is
   * unrecognized.
   *
   * @param string $sobiModelSelectionMode
   */
  public function setSobiModelSelectionMode($sobiModelSelectionMode)
  {
    $this->sobiModelSelectionMode = $sobiModelSelectionMode;
  }
  /**
   * @return string
   */
  public function getSobiModelSelectionMode()
  {
    return $this->sobiModelSelectionMode;
  }
  /**
   * Output only. The concrete `model_id` from `resolved_models` that the client
   * sends as the task's model when this virtual entry is selected.
   *
   * @param string $targetModelId
   */
  public function setTargetModelId($targetModelId)
  {
    $this->targetModelId = $targetModelId;
  }
  /**
   * @return string
   */
  public function getTargetModelId()
  {
    return $this->targetModelId;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDiscoveryengineV1WidgetConfigUiSettingsModelConfigInfoVirtualModel::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1WidgetConfigUiSettingsModelConfigInfoVirtualModel');
