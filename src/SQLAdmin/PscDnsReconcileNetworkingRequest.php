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

namespace Google\Service\SQLAdmin;

class PscDnsReconcileNetworkingRequest extends \Google\Collection
{
  protected $collection_key = 'networks';
  /**
   * Optional. Set `true` to force the reset and reapplication of Private
   * Service Connect connectivity infrastructure if standard reconciliation does
   * not resolve automated DNS issues. This operation might cause a brief
   * disruption in network connectivity for connected VPC networks while
   * settings are reapplied. Use this option only when standard reconciliation
   * fails to resolve networking issues (for example, if connectivity resources
   * are stuck in an updating or creating state).
   *
   * @var bool
   */
  public $force;
  /**
   * Optional. List of specific consumer VPC networks to reconcile. They must be
   * specified as full resource names (e.g., "projects/my-consumer-
   * project/global/networks/prod-vpc"). If empty, recreates Write Endpoints for
   * all the consumer networks associated with this instance.
   *
   * @var string[]
   */
  public $networks;

  /**
   * Optional. Set `true` to force the reset and reapplication of Private
   * Service Connect connectivity infrastructure if standard reconciliation does
   * not resolve automated DNS issues. This operation might cause a brief
   * disruption in network connectivity for connected VPC networks while
   * settings are reapplied. Use this option only when standard reconciliation
   * fails to resolve networking issues (for example, if connectivity resources
   * are stuck in an updating or creating state).
   *
   * @param bool $force
   */
  public function setForce($force)
  {
    $this->force = $force;
  }
  /**
   * @return bool
   */
  public function getForce()
  {
    return $this->force;
  }
  /**
   * Optional. List of specific consumer VPC networks to reconcile. They must be
   * specified as full resource names (e.g., "projects/my-consumer-
   * project/global/networks/prod-vpc"). If empty, recreates Write Endpoints for
   * all the consumer networks associated with this instance.
   *
   * @param string[] $networks
   */
  public function setNetworks($networks)
  {
    $this->networks = $networks;
  }
  /**
   * @return string[]
   */
  public function getNetworks()
  {
    return $this->networks;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(PscDnsReconcileNetworkingRequest::class, 'Google_Service_SQLAdmin_PscDnsReconcileNetworkingRequest');
