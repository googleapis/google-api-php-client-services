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

class GoogleCloudAiplatformV1Detector extends \Google\Model
{
  /**
   * Unspecified state.
   */
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  /**
   * The detector is active and scanning.
   */
  public const STATE_ACTIVE = 'ACTIVE';
  /**
   * The detector is turned off.
   */
  public const STATE_DISABLED = 'DISABLED';
  protected $customDetectorConfigType = GoogleCloudAiplatformV1CustomDetectorConfig::class;
  protected $customDetectorConfigDataType = '';
  /**
   * Optional. A description of what the detector scans for.
   *
   * @var string
   */
  public $description;
  /**
   * Optional. The human-readable name of the detector. Example: "Large refund
   * issued".
   *
   * @var string
   */
  public $displayName;
  /**
   * Identifier. The resource name of the detector. Format:
   * `projects/{project}/locations/{location}/detectors/{detector}`
   *
   * @var string
   */
  public $name;
  /**
   * Output only. When this revision was created.
   *
   * @var string
   */
  public $revisionCreateTime;
  /**
   * Output only. The revision id of the configuration in this response.
   *
   * @var string
   */
  public $revisionId;
  /**
   * Output only. The revision that runs when this detector is ACTIVE. Set
   * whatever the state, because the selected revision is kept through a
   * disable. May differ from `revision_id`: an edit does not change the
   * selected revision, so `revision_id != selected_revision_id` means this
   * detector is holding an edit that enabling it would not apply.
   *
   * @var string
   */
  public $selectedRevisionId;
  /**
   * Output only. The state of the detector. Only an ACTIVE detector scans.
   *
   * @var string
   */
  public $state;

  /**
   * Optional. The detection logic for a customer-defined detector. Unset on
   * Google-managed detectors, whose logic is not customer visible.
   *
   * @param GoogleCloudAiplatformV1CustomDetectorConfig $customDetectorConfig
   */
  public function setCustomDetectorConfig(GoogleCloudAiplatformV1CustomDetectorConfig $customDetectorConfig)
  {
    $this->customDetectorConfig = $customDetectorConfig;
  }
  /**
   * @return GoogleCloudAiplatformV1CustomDetectorConfig
   */
  public function getCustomDetectorConfig()
  {
    return $this->customDetectorConfig;
  }
  /**
   * Optional. A description of what the detector scans for.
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
   * Optional. The human-readable name of the detector. Example: "Large refund
   * issued".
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
   * Identifier. The resource name of the detector. Format:
   * `projects/{project}/locations/{location}/detectors/{detector}`
   *
   * @param string $name
   */
  public function setName($name)
  {
    $this->name = $name;
  }
  /**
   * @return string
   */
  public function getName()
  {
    return $this->name;
  }
  /**
   * Output only. When this revision was created.
   *
   * @param string $revisionCreateTime
   */
  public function setRevisionCreateTime($revisionCreateTime)
  {
    $this->revisionCreateTime = $revisionCreateTime;
  }
  /**
   * @return string
   */
  public function getRevisionCreateTime()
  {
    return $this->revisionCreateTime;
  }
  /**
   * Output only. The revision id of the configuration in this response.
   *
   * @param string $revisionId
   */
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  /**
   * @return string
   */
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  /**
   * Output only. The revision that runs when this detector is ACTIVE. Set
   * whatever the state, because the selected revision is kept through a
   * disable. May differ from `revision_id`: an edit does not change the
   * selected revision, so `revision_id != selected_revision_id` means this
   * detector is holding an edit that enabling it would not apply.
   *
   * @param string $selectedRevisionId
   */
  public function setSelectedRevisionId($selectedRevisionId)
  {
    $this->selectedRevisionId = $selectedRevisionId;
  }
  /**
   * @return string
   */
  public function getSelectedRevisionId()
  {
    return $this->selectedRevisionId;
  }
  /**
   * Output only. The state of the detector. Only an ACTIVE detector scans.
   *
   * Accepted values: STATE_UNSPECIFIED, ACTIVE, DISABLED
   *
   * @param self::STATE_* $state
   */
  public function setState($state)
  {
    $this->state = $state;
  }
  /**
   * @return self::STATE_*
   */
  public function getState()
  {
    return $this->state;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudAiplatformV1Detector::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Detector');
