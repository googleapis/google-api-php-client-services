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

class AuditCloudControlDetail extends \Google\Collection
{
  protected $collection_key = 'parameters';
  /**
   * Output only. The description of the cloud control.
   *
   * @var string
   */
  public $description;
  /**
   * Output only. The friendly name of the cloud control.
   *
   * @var string
   */
  public $displayName;
  /**
   * Output only. The major version of the cloud control.
   *
   * @var string
   */
  public $majorRevisionId;
  /**
   * Output only. The name of the cloud control, in one of the following
   * formats: * `organizations/{organization}/locations/{location}/cloudControls
   * /{cloud_control}` *
   * `projects/{project}/locations/{location}/cloudControls/{cloud_control}`
   * When available, this value matches the `cloud_control_resource_name` field
   * of the `AuditObservationDetail` messages that were evaluated for this cloud
   * control.
   *
   * @var string
   */
  public $name;
  protected $parametersType = AuditParameter::class;
  protected $parametersDataType = 'array';

  /**
   * Output only. The description of the cloud control.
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
   * Output only. The friendly name of the cloud control.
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
   * Output only. The major version of the cloud control.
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
   * Output only. The name of the cloud control, in one of the following
   * formats: * `organizations/{organization}/locations/{location}/cloudControls
   * /{cloud_control}` *
   * `projects/{project}/locations/{location}/cloudControls/{cloud_control}`
   * When available, this value matches the `cloud_control_resource_name` field
   * of the `AuditObservationDetail` messages that were evaluated for this cloud
   * control.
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
   * Output only. The effective parameter values, including your overrides and
   * default values, that were used to evaluate the cloud control.
   *
   * @param AuditParameter[] $parameters
   */
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  /**
   * @return AuditParameter[]
   */
  public function getParameters()
  {
    return $this->parameters;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(AuditCloudControlDetail::class, 'Google_Service_CloudAuditManager_AuditCloudControlDetail');
