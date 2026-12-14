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

namespace Google\Service\BigtableAdmin;

class UpdateNodeScalingFactorRequest extends \Google\Model
{
  /**
   * No node scaling specified. Defaults to NODE_SCALING_FACTOR_1X.
   */
  public const NODE_SCALING_FACTOR_NODE_SCALING_FACTOR_UNSPECIFIED = 'NODE_SCALING_FACTOR_UNSPECIFIED';
  /**
   * The cluster is running with a scaling factor of 1.
   */
  public const NODE_SCALING_FACTOR_NODE_SCALING_FACTOR_1X = 'NODE_SCALING_FACTOR_1X';
  /**
   * The cluster is running with a scaling factor of 2. All node count values
   * must be in increments of 2 with this scaling factor enabled, otherwise an
   * INVALID_ARGUMENT error will be returned.
   */
  public const NODE_SCALING_FACTOR_NODE_SCALING_FACTOR_2X = 'NODE_SCALING_FACTOR_2X';
  /**
   * Required. The unique name of the cluster to update. Values are of the form
   * `projects/{project}/instances/{instance}/clusters/{cluster}`.
   *
   * @var string
   */
  public $name;
  /**
   * Required. The node scaling factor to set for the cluster.
   *
   * @var string
   */
  public $nodeScalingFactor;

  /**
   * Required. The unique name of the cluster to update. Values are of the form
   * `projects/{project}/instances/{instance}/clusters/{cluster}`.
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
   * Required. The node scaling factor to set for the cluster.
   *
   * Accepted values: NODE_SCALING_FACTOR_UNSPECIFIED, NODE_SCALING_FACTOR_1X,
   * NODE_SCALING_FACTOR_2X
   *
   * @param self::NODE_SCALING_FACTOR_* $nodeScalingFactor
   */
  public function setNodeScalingFactor($nodeScalingFactor)
  {
    $this->nodeScalingFactor = $nodeScalingFactor;
  }
  /**
   * @return self::NODE_SCALING_FACTOR_*
   */
  public function getNodeScalingFactor()
  {
    return $this->nodeScalingFactor;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(UpdateNodeScalingFactorRequest::class, 'Google_Service_BigtableAdmin_UpdateNodeScalingFactorRequest');
