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

namespace Google\Service\Container;

class ScaleToZeroConfig extends \Google\Model
{
  /**
   * Optional. Delay before cluster is scaled down to 0 nodes by Cluster
   * Autoscaler. Must be between `0` seconds and `3` hours, inclusive. Default
   * value is `3` hours. On Standard clusters, `delay` can only be set when
   * `enabled` is `true`.
   *
   * @var string
   */
  public $delay;
  /**
   * Optional. Specifies whether Cluster Autoscaler should scale down the
   * cluster to 0 nodes when there are no non-system workloads running. Defaults
   * to `false` on Standard clusters. On Autopilot clusters, scale-to-zero is
   * always enabled and `enabled` can't be set to `false`.
   *
   * @var bool
   */
  public $enabled;

  /**
   * Optional. Delay before cluster is scaled down to 0 nodes by Cluster
   * Autoscaler. Must be between `0` seconds and `3` hours, inclusive. Default
   * value is `3` hours. On Standard clusters, `delay` can only be set when
   * `enabled` is `true`.
   *
   * @param string $delay
   */
  public function setDelay($delay)
  {
    $this->delay = $delay;
  }
  /**
   * @return string
   */
  public function getDelay()
  {
    return $this->delay;
  }
  /**
   * Optional. Specifies whether Cluster Autoscaler should scale down the
   * cluster to 0 nodes when there are no non-system workloads running. Defaults
   * to `false` on Standard clusters. On Autopilot clusters, scale-to-zero is
   * always enabled and `enabled` can't be set to `false`.
   *
   * @param bool $enabled
   */
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  /**
   * @return bool
   */
  public function getEnabled()
  {
    return $this->enabled;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ScaleToZeroConfig::class, 'Google_Service_Container_ScaleToZeroConfig');
