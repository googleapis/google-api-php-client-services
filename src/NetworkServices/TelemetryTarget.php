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

class TelemetryTarget extends \Google\Collection
{
  protected $collection_key = 'resources';
  /**
   * Required. Lists references to the resources that are targeted by the
   * policy. Types of resources supported: - `run.googleapis.com/` -
   * `compute.googleapis.com/` - `networkservices.googleapis.com/` The format
   * must be the full resource name of a supported resource. Examples: `//run.go
   * ogleapis.com/projects/{project}/locations/{location}/services/{service}`
   * `//compute.googleapis.com/projects/my-project/global/forwardingRules/my-
   * fr-1` `//compute.googleapis.com/projects/my-project/regions/us-
   * central1/forwardingRules/my-fr-1`
   * `//networkservices.googleapis.com/projects/my-project/locations/us-
   * central1/gateways/my-secure-web-proxy-gateway`
   * `//networkservices.googleapis.com/projects/my-project/locations/us-
   * east1/agentGateways/my-agent-gateway`
   *
   * @var string[]
   */
  public $resources;

  /**
   * Required. Lists references to the resources that are targeted by the
   * policy. Types of resources supported: - `run.googleapis.com/` -
   * `compute.googleapis.com/` - `networkservices.googleapis.com/` The format
   * must be the full resource name of a supported resource. Examples: `//run.go
   * ogleapis.com/projects/{project}/locations/{location}/services/{service}`
   * `//compute.googleapis.com/projects/my-project/global/forwardingRules/my-
   * fr-1` `//compute.googleapis.com/projects/my-project/regions/us-
   * central1/forwardingRules/my-fr-1`
   * `//networkservices.googleapis.com/projects/my-project/locations/us-
   * central1/gateways/my-secure-web-proxy-gateway`
   * `//networkservices.googleapis.com/projects/my-project/locations/us-
   * east1/agentGateways/my-agent-gateway`
   *
   * @param string[] $resources
   */
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  /**
   * @return string[]
   */
  public function getResources()
  {
    return $this->resources;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(TelemetryTarget::class, 'Google_Service_NetworkServices_TelemetryTarget');
