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

namespace Google\Service\NetworkServices;

class TelemetryPolicy extends \Google\Model
{
  /**
   * Optional. User-provided annotations.
   *
   * @var string[]
   */
  public $annotations;
  /**
   * Output only. Indicates the timestamp when the resource was created.
   *
   * @var string
   */
  public $createTime;
  /**
   * Output only. The time when this resource was soft-deleted. Only populated
   * if the resource is in the process of being deleted.
   *
   * @var string
   */
  public $deleteTime;
  /**
   * Optional. Provides a human-readable name for the policy.
   *
   * @var string
   */
  public $displayName;
  /**
   * Provides a mechanism for optimistic concurrency control. If this is
   * provided, it must match the server's etag. If the provided etag does not
   * match the server's etag, the request will fail with a 409 ABORTED error.
   *
   * @var string
   */
  public $etag;
  /**
   * Optional. Set of label tags associated with the TelemetryPolicy resource.
   *
   * @var string[]
   */
  public $labels;
  /**
   * Identifier. Represents the resource name of the policy. Format: `projects/{
   * project}/locations/{location}/telemetryPolicies/{telemetry_policy}`
   *
   * @var string
   */
  public $name;
  /**
   * Output only. If true, the service is currently reconciling the resource to
   * the desired state.
   *
   * @var bool
   */
  public $reconciling;
  protected $telemetryTargetType = TelemetryTarget::class;
  protected $telemetryTargetDataType = '';
  protected $tracingConfigurationType = TracingConfiguration::class;
  protected $tracingConfigurationDataType = '';
  /**
   * Output only. Specifies the server-assigned unique identifier for the
   * policy.
   *
   * @var string
   */
  public $uid;
  /**
   * Output only. Indicates the timestamp when the resource was last updated.
   *
   * @var string
   */
  public $updateTime;

  /**
   * Optional. User-provided annotations.
   *
   * @param string[] $annotations
   */
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  /**
   * @return string[]
   */
  public function getAnnotations()
  {
    return $this->annotations;
  }
  /**
   * Output only. Indicates the timestamp when the resource was created.
   *
   * @param string $createTime
   */
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  /**
   * @return string
   */
  public function getCreateTime()
  {
    return $this->createTime;
  }
  /**
   * Output only. The time when this resource was soft-deleted. Only populated
   * if the resource is in the process of being deleted.
   *
   * @param string $deleteTime
   */
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  /**
   * @return string
   */
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  /**
   * Optional. Provides a human-readable name for the policy.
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
   * Provides a mechanism for optimistic concurrency control. If this is
   * provided, it must match the server's etag. If the provided etag does not
   * match the server's etag, the request will fail with a 409 ABORTED error.
   *
   * @param string $etag
   */
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  /**
   * @return string
   */
  public function getEtag()
  {
    return $this->etag;
  }
  /**
   * Optional. Set of label tags associated with the TelemetryPolicy resource.
   *
   * @param string[] $labels
   */
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  /**
   * @return string[]
   */
  public function getLabels()
  {
    return $this->labels;
  }
  /**
   * Identifier. Represents the resource name of the policy. Format: `projects/{
   * project}/locations/{location}/telemetryPolicies/{telemetry_policy}`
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
   * Output only. If true, the service is currently reconciling the resource to
   * the desired state.
   *
   * @param bool $reconciling
   */
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  /**
   * @return bool
   */
  public function getReconciling()
  {
    return $this->reconciling;
  }
  /**
   * Required. Specifies the set of targets to which this telemetry policy
   * applies.
   *
   * @param TelemetryTarget $telemetryTarget
   */
  public function setTelemetryTarget(TelemetryTarget $telemetryTarget)
  {
    $this->telemetryTarget = $telemetryTarget;
  }
  /**
   * @return TelemetryTarget
   */
  public function getTelemetryTarget()
  {
    return $this->telemetryTarget;
  }
  /**
   * Optional. Specifies the top-level configuration block within the telemetry
   * policy that contains all the settings for how tracing will be applied to
   * the target resources.
   *
   * @param TracingConfiguration $tracingConfiguration
   */
  public function setTracingConfiguration(TracingConfiguration $tracingConfiguration)
  {
    $this->tracingConfiguration = $tracingConfiguration;
  }
  /**
   * @return TracingConfiguration
   */
  public function getTracingConfiguration()
  {
    return $this->tracingConfiguration;
  }
  /**
   * Output only. Specifies the server-assigned unique identifier for the
   * policy.
   *
   * @param string $uid
   */
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  /**
   * @return string
   */
  public function getUid()
  {
    return $this->uid;
  }
  /**
   * Output only. Indicates the timestamp when the resource was last updated.
   *
   * @param string $updateTime
   */
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  /**
   * @return string
   */
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(TelemetryPolicy::class, 'Google_Service_NetworkServices_TelemetryPolicy');
