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

namespace Google\Service\CloudAuditManager;

class AuditFrameworkDetail extends \Google\Collection
{
  /**
   * Default value. This value is unused.
   */
  public const TYPE_FRAMEWORK_TYPE_UNSPECIFIED = 'FRAMEWORK_TYPE_UNSPECIFIED';
  /**
   * A framework that's provided and managed by Google.
   */
  public const TYPE_BUILT_IN = 'BUILT_IN';
  /**
   * A framework that's created and managed by you.
   */
  public const TYPE_CUSTOM = 'CUSTOM';
  protected $collection_key = 'cloudControls';
  protected $cloudControlGroupsType = AuditCloudControlGroupDetail::class;
  protected $cloudControlGroupsDataType = 'array';
  protected $cloudControlsType = AuditCloudControlDetail::class;
  protected $cloudControlsDataType = 'array';
  /**
   * Output only. The description of the framework.
   *
   * @var string
   */
  public $description;
  /**
   * Output only. The friendly name of the framework.
   *
   * @var string
   */
  public $displayName;
  /**
   * Output only. The major version of the framework that was used for the audit
   * report.
   *
   * @var string
   */
  public $majorRevisionId;
  /**
   * Output only. The name of the framework, in one of the following formats: *
   * `organizations/{organization}/locations/{location}/frameworks/{framework}`
   * * `projects/{project}/locations/{location}/frameworks/{framework}`
   *
   * @var string
   */
  public $name;
  /**
   * Output only. The type of framework.
   *
   * @var string
   */
  public $type;

  /**
   * Output only. The cloud control groups that are included in the framework.
   *
   * @param AuditCloudControlGroupDetail[] $cloudControlGroups
   */
  public function setCloudControlGroups($cloudControlGroups)
  {
    $this->cloudControlGroups = $cloudControlGroups;
  }
  /**
   * @return AuditCloudControlGroupDetail[]
   */
  public function getCloudControlGroups()
  {
    return $this->cloudControlGroups;
  }
  /**
   * Output only. The cloud controls that are directly included in the framework
   * without a cloud control group.
   *
   * @param AuditCloudControlDetail[] $cloudControls
   */
  public function setCloudControls($cloudControls)
  {
    $this->cloudControls = $cloudControls;
  }
  /**
   * @return AuditCloudControlDetail[]
   */
  public function getCloudControls()
  {
    return $this->cloudControls;
  }
  /**
   * Output only. The description of the framework.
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
   * Output only. The friendly name of the framework.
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
   * Output only. The major version of the framework that was used for the audit
   * report.
   *
   * @param string $majorRevisionId
   */
  public function setMajorRevisionId($majorRevisionId)
  {
    $this->majorRevisionId = $majorRevisionId;
  }
  /**
   * @return string
   */
  public function getMajorRevisionId()
  {
    return $this->majorRevisionId;
  }
  /**
   * Output only. The name of the framework, in one of the following formats: *
   * `organizations/{organization}/locations/{location}/frameworks/{framework}`
   * * `projects/{project}/locations/{location}/frameworks/{framework}`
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
   * Output only. The type of framework.
   *
   * Accepted values: FRAMEWORK_TYPE_UNSPECIFIED, BUILT_IN, CUSTOM
   *
   * @param self::TYPE_* $type
   */
  public function setType($type)
  {
    $this->type = $type;
  }
  /**
   * @return self::TYPE_*
   */
  public function getType()
  {
    return $this->type;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(AuditFrameworkDetail::class, 'Google_Service_CloudAuditManager_AuditFrameworkDetail');
