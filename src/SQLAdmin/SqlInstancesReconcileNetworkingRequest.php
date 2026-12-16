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

class SqlInstancesReconcileNetworkingRequest extends \Google\Model
{
  /**
   * Optional. Region of the Cloud SQL instance.
   *
   * @var string
   */
  public $location;
  protected $pscDnsType = PscDnsReconcileNetworkingRequest::class;
  protected $pscDnsDataType = '';

  /**
   * Optional. Region of the Cloud SQL instance.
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
   * Request to recreate Private Service Connect DNS write endpoints and
   * reconcile Private Service Connect connectivity infrastructure for the
   * instance.
   *
   * @param PscDnsReconcileNetworkingRequest $pscDns
   */
  public function setPscDns(PscDnsReconcileNetworkingRequest $pscDns)
  {
    $this->pscDns = $pscDns;
  }
  /**
   * @return PscDnsReconcileNetworkingRequest
   */
  public function getPscDns()
  {
    return $this->pscDns;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(SqlInstancesReconcileNetworkingRequest::class, 'Google_Service_SQLAdmin_SqlInstancesReconcileNetworkingRequest');
