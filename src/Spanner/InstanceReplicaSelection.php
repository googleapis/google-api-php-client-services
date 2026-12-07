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

namespace Google\Service\Spanner;

class InstanceReplicaSelection extends \Google\Model
{
  /**
   * Not specified.
   */
  public const REPLICA_TYPE_REPLICA_TYPE_UNSPECIFIED = 'REPLICA_TYPE_UNSPECIFIED';
  /**
   * Read-write replicas support both reads and writes. These replicas: *
   * Maintain a full copy of your data. * Serve reads. * Can vote whether to
   * commit a write. * Participate in leadership election. * Are eligible to
   * become a leader.
   */
  public const REPLICA_TYPE_READ_WRITE = 'READ_WRITE';
  /**
   * Read-only replicas only support reads (not writes). Read-only replicas: *
   * Maintain a full copy of your data. * Serve reads. * Do not participate in
   * voting to commit writes. * Are not eligible to become a leader.
   */
  public const REPLICA_TYPE_READ_ONLY = 'READ_ONLY';
  /**
   * Witness replicas don't support reads but do participate in voting to commit
   * writes. Witness replicas: * Do not maintain a full copy of data. * Do not
   * serve reads. * Vote whether to commit writes. * Participate in leader
   * election but are not eligible to become leader.
   */
  public const REPLICA_TYPE_WITNESS = 'WITNESS';
  /**
   * Required. Name of the location of the replicas (for example, "us-
   * central1").
   *
   * @var string
   */
  public $location;
  /**
   * Optional. The type of replica.
   *
   * @var string
   */
  public $replicaType;

  /**
   * Required. Name of the location of the replicas (for example, "us-
   * central1").
   *
   * @param string $location
   */
  public function setLocation($location)
  {
    $this->location = $location;
  }
  /**
   * @return string
   */
  public function getLocation()
  {
    return $this->location;
  }
  /**
   * Optional. The type of replica.
   *
   * Accepted values: REPLICA_TYPE_UNSPECIFIED, READ_WRITE, READ_ONLY, WITNESS
   *
   * @param self::REPLICA_TYPE_* $replicaType
   */
  public function setReplicaType($replicaType)
  {
    $this->replicaType = $replicaType;
  }
  /**
   * @return self::REPLICA_TYPE_*
   */
  public function getReplicaType()
  {
    return $this->replicaType;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(InstanceReplicaSelection::class, 'Google_Service_Spanner_InstanceReplicaSelection');
