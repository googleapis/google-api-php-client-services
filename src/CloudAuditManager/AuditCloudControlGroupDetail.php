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

class AuditCloudControlGroupDetail extends \Google\Collection
{
  /**
   * Default value. This value is unused.
   */
  public const TYPE_CLOUD_CONTROL_GROUP_TYPE_UNSPECIFIED = 'CLOUD_CONTROL_GROUP_TYPE_UNSPECIFIED';
  /**
   * A cloud control group that's provided and managed by Google.
   */
  public const TYPE_BUILT_IN = 'BUILT_IN';
  /**
   * A cloud control group that's created and managed by you.
   */
  public const TYPE_CUSTOM = 'CUSTOM';
  protected $collection_key = 'cloudControls';
  protected $cloudControlsType = AuditCloudControlDetail::class;
  protected $cloudControlsDataType = 'array';
  /**
   * Output only. The name of the industry-defined control that's associated
   * with the cloud controls in this group, in one of the following formats: *
   * `organizations/{organization}/locations/{location}/controls/{control}` *
   * `projects/{project}/locations/{location}/controls/{control}` Empty if the
   * cloud control group isn't associated with a control.
   *
   * @var string
   */
  public $control;
  /**
   * Output only. The identifier of the control that's associated with the cloud
   * control group. The identifier is the same as the control report name. It
   * isn't necessarily the same as the `{control}` segment of the `control`
   * resource name. Empty if the cloud control group isn't associated with a
   * control.
   *
   * @var string
   */
  public $controlId;
  /**
   * Output only. The description of the cloud control group.
   *
   * @var string
   */
  public $description;
  /**
   * Output only. The major version of the cloud control group.
   *
   * @var string
   */
  public $majorRevisionId;
  /**
   * Output only. The name of the cloud control group, in one of the following
   * formats: * `organizations/{organization}/locations/{location}/cloudControlG
   * roups/{cloud_control_group}` * `projects/{project}/locations/{location}/clo
   * udControlGroups/{cloud_control_group}`
   *
   * @var string
   */
  public $name;
  /**
   * Output only. The type of cloud control group.
   *
   * @var string
   */
  public $type;

  /**
   * Output only. The cloud controls that are included in the cloud control
   * group.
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
   * Output only. The name of the industry-defined control that's associated
   * with the cloud controls in this group, in one of the following formats: *
   * `organizations/{organization}/locations/{location}/controls/{control}` *
   * `projects/{project}/locations/{location}/controls/{control}` Empty if the
   * cloud control group isn't associated with a control.
   *
   * @param string $control
   */
  public function setControl($control)
  {
    $this->control = $control;
  }
  /**
   * @return string
   */
  public function getControl()
  {
    return $this->control;
  }
  /**
   * Output only. The identifier of the control that's associated with the cloud
   * control group. The identifier is the same as the control report name. It
   * isn't necessarily the same as the `{control}` segment of the `control`
   * resource name. Empty if the cloud control group isn't associated with a
   * control.
   *
   * @param string $controlId
   */
  public function setControlId($controlId)
  {
    $this->controlId = $controlId;
  }
  /**
   * @return string
   */
  public function getControlId()
  {
    return $this->controlId;
  }
  /**
   * Output only. The description of the cloud control group.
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
   * Output only. The major version of the cloud control group.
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
   * Output only. The name of the cloud control group, in one of the following
   * formats: * `organizations/{organization}/locations/{location}/cloudControlG
   * roups/{cloud_control_group}` * `projects/{project}/locations/{location}/clo
   * udControlGroups/{cloud_control_group}`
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
   * Output only. The type of cloud control group.
   *
   * Accepted values: CLOUD_CONTROL_GROUP_TYPE_UNSPECIFIED, BUILT_IN, CUSTOM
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
class_alias(AuditCloudControlGroupDetail::class, 'Google_Service_CloudAuditManager_AuditCloudControlGroupDetail');
