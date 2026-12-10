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

class GoogleCloudDiscoveryengineV1WidgetConfigUiSettingsModelConfigInfoResolvedModel extends \Google\Model
{
  protected $adminViewType = GoogleCloudDiscoveryengineV1WidgetConfigUiSettingsModelConfigInfoResolvedModelAdminView::class;
  protected $adminViewDataType = '';
  /**
   * Output only. Localized description text (e.g. `State-of-the-art
   * reasoning`). Localized using the same locale as `display_name`.
   *
   * @var string
   */
  public $description;
  /**
   * Output only. Localized display name of the model (e.g. `Gemini 3.1 Pro`).
   * Localized server-side based on the LookupWidgetConfigRequest.language_code
   * and LookupWidgetConfigRequest.region_code of the request.
   *
   * @var string
   */
  public $displayName;
  /**
   * Output only. The effort level to run Sobi tasks on this model at (e.g.
   * `high`). Empty means the backend names none. Valid values are those of
   * `TaskSpec.ModelConfig.effort_level` in the Sobi TaskService API .
   *
   * @var string
   */
  public $effortLevel;
  /**
   * Output only. Groups models that render together in the selector. Models
   * sharing a value form one group; empty means the model belongs to no group.
   * Compared for equality only -- never parsed, and never shown to a user, so
   * it is not localized.
   *
   * @var string
   */
  public $family;
  /**
   * Output only. GM3-compatible icon token associated with the model (e.g.
   * `rocket_launch`, `bolt`, `graph_5`).
   *
   * @var string
   */
  public $icon;
  /**
   * Output only. Absolute URL of a brand mark to render instead of `icon`, for
   * models whose vendor logo is not a GM3 glyph. `icon` stays populated as the
   * fallback, so a client that does not render images, or that fails to fetch
   * this one, shows the glyph instead of nothing.
   *
   * @var string
   */
  public $iconUrl;
  /**
   * Output only. Whether the model is currently in preview. Clients should
   * surface this via a "Preview" badge in the selector UI.
   *
   * @var bool
   */
  public $isPreview;
  /**
   * Output only. Short label shown in the compact selector bar chip (e.g. `3.x
   * Flash`) as opposed to the full `display_name` (`Gemini 3.x Flash`). Falls
   * back to `display_name` when the backend registry does not specify a
   * distinct short label.
   *
   * @var string
   */
  public $label;
  /**
   * Output only. Unique identifier of the model (e.g. `gemini-2.5-flash`,
   * `gemini-3.1-pro-preview`). This is the same identifier that clients pass
   * back to the assistant service to select this model. Virtual / "pseudo"
   * models (e.g. `gemini-fast`) are also valid values here; they are resolved
   * to the underlying concrete model on the backend.
   *
   * @var string
   */
  public $modelId;
  /**
   * Output only. Whether this model should be promoted in the GE chat homepage
   * banner.
   *
   * @var bool
   */
  public $promoted;

  /**
   * Output only. Admin-surface metadata; populated only for the Console admin
   * Feature Control page (see `AdminView`). Unset for end-user surfaces.
   *
   * @param GoogleCloudDiscoveryengineV1WidgetConfigUiSettingsModelConfigInfoResolvedModelAdminView $adminView
   */
  public function setAdminView(GoogleCloudDiscoveryengineV1WidgetConfigUiSettingsModelConfigInfoResolvedModelAdminView $adminView)
  {
    $this->adminView = $adminView;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1WidgetConfigUiSettingsModelConfigInfoResolvedModelAdminView
   */
  public function getAdminView()
  {
    return $this->adminView;
  }
  /**
   * Output only. Localized description text (e.g. `State-of-the-art
   * reasoning`). Localized using the same locale as `display_name`.
   *
   * @param string $description
   */
  public function setDescription($description)
  {
    $this->description = $description;
  }
  /**
   * @return string
   */
  public function getDescription()
  {
    return $this->description;
  }
  /**
   * Output only. Localized display name of the model (e.g. `Gemini 3.1 Pro`).
   * Localized server-side based on the LookupWidgetConfigRequest.language_code
   * and LookupWidgetConfigRequest.region_code of the request.
   *
   * @param string $displayName
   */
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  /**
   * @return string
   */
  public function getDisplayName()
  {
    return $this->displayName;
  }
  /**
   * Output only. The effort level to run Sobi tasks on this model at (e.g.
   * `high`). Empty means the backend names none. Valid values are those of
   * `TaskSpec.ModelConfig.effort_level` in the Sobi TaskService API .
   *
   * @param string $effortLevel
   */
  public function setEffortLevel($effortLevel)
  {
    $this->effortLevel = $effortLevel;
  }
  /**
   * @return string
   */
  public function getEffortLevel()
  {
    return $this->effortLevel;
  }
  /**
   * Output only. Groups models that render together in the selector. Models
   * sharing a value form one group; empty means the model belongs to no group.
   * Compared for equality only -- never parsed, and never shown to a user, so
   * it is not localized.
   *
   * @param string $family
   */
  public function setFamily($family)
  {
    $this->family = $family;
  }
  /**
   * @return string
   */
  public function getFamily()
  {
    return $this->family;
  }
  /**
   * Output only. GM3-compatible icon token associated with the model (e.g.
   * `rocket_launch`, `bolt`, `graph_5`).
   *
   * @param string $icon
   */
  public function setIcon($icon)
  {
    $this->icon = $icon;
  }
  /**
   * @return string
   */
  public function getIcon()
  {
    return $this->icon;
  }
  /**
   * Output only. Absolute URL of a brand mark to render instead of `icon`, for
   * models whose vendor logo is not a GM3 glyph. `icon` stays populated as the
   * fallback, so a client that does not render images, or that fails to fetch
   * this one, shows the glyph instead of nothing.
   *
   * @param string $iconUrl
   */
  public function setIconUrl($iconUrl)
  {
    $this->iconUrl = $iconUrl;
  }
  /**
   * @return string
   */
  public function getIconUrl()
  {
    return $this->iconUrl;
  }
  /**
   * Output only. Whether the model is currently in preview. Clients should
   * surface this via a "Preview" badge in the selector UI.
   *
   * @param bool $isPreview
   */
  public function setIsPreview($isPreview)
  {
    $this->isPreview = $isPreview;
  }
  /**
   * @return bool
   */
  public function getIsPreview()
  {
    return $this->isPreview;
  }
  /**
   * Output only. Short label shown in the compact selector bar chip (e.g. `3.x
   * Flash`) as opposed to the full `display_name` (`Gemini 3.x Flash`). Falls
   * back to `display_name` when the backend registry does not specify a
   * distinct short label.
   *
   * @param string $label
   */
  public function setLabel($label)
  {
    $this->label = $label;
  }
  /**
   * @return string
   */
  public function getLabel()
  {
    return $this->label;
  }
  /**
   * Output only. Unique identifier of the model (e.g. `gemini-2.5-flash`,
   * `gemini-3.1-pro-preview`). This is the same identifier that clients pass
   * back to the assistant service to select this model. Virtual / "pseudo"
   * models (e.g. `gemini-fast`) are also valid values here; they are resolved
   * to the underlying concrete model on the backend.
   *
   * @param string $modelId
   */
  public function setModelId($modelId)
  {
    $this->modelId = $modelId;
  }
  /**
   * @return string
   */
  public function getModelId()
  {
    return $this->modelId;
  }
  /**
   * Output only. Whether this model should be promoted in the GE chat homepage
   * banner.
   *
   * @param bool $promoted
   */
  public function setPromoted($promoted)
  {
    $this->promoted = $promoted;
  }
  /**
   * @return bool
   */
  public function getPromoted()
  {
    return $this->promoted;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDiscoveryengineV1WidgetConfigUiSettingsModelConfigInfoResolvedModel::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1WidgetConfigUiSettingsModelConfigInfoResolvedModel');
