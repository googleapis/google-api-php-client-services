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

namespace Google\Service\NetworkManagement;

class GoogleManagedServiceInfo extends \Google\Model
{
  /**
   * Service type is unspecified.
   */
  public const SERVICE_TYPE_SERVICE_TYPE_UNSPECIFIED = 'SERVICE_TYPE_UNSPECIFIED';
  /**
   * Cloud SQL Instance.
   */
  public const SERVICE_TYPE_CLOUD_SQL = 'CLOUD_SQL';
  /**
   * GKE Cluster control plane.
   */
  public const SERVICE_TYPE_GKE_CLUSTER_CONTROL_PLANE = 'GKE_CLUSTER_CONTROL_PLANE';
  /**
   * Redis Cluster.
   */
  public const SERVICE_TYPE_REDIS_CLUSTER = 'REDIS_CLUSTER';
  /**
   * Redis Instance.
   */
  public const SERVICE_TYPE_REDIS_INSTANCE = 'REDIS_INSTANCE';
  /**
   * DMS Private Connection.
   */
  public const SERVICE_TYPE_DMS_PRIVATE_CONNECTION = 'DMS_PRIVATE_CONNECTION';
  /**
   * Datastream Private Connection.
   */
  public const SERVICE_TYPE_DATASTREAM_PRIVATE_CONNECTION = 'DATASTREAM_PRIVATE_CONNECTION';
  /**
   * IP address of the Google-managed service endpoint (if relevant).
   *
   * @var string
   */
  public $ipAddress;
  /**
   * URI of the Google-managed service endpoint network (if relevant). Format:
   * `projects/{project}/global/networks/{network}`
   *
   * @var string
   */
  public $networkUri;
  /**
   * Type of a Google-managed service.
   *
   * @var string
   */
  public $serviceType;
  /**
   * URI of the Google-managed service. For example: *
   * `"projects/{project}/instances/{instance}"` (Cloud SQL) *
   * `"projects/{project}/locations/{location}/instances/{instance}"` (Redis
   * Instance)
   *
   * @var string
   */
  public $serviceUri;

  /**
   * IP address of the Google-managed service endpoint (if relevant).
   *
   * @param string $ipAddress
   */
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  /**
   * @return string
   */
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  /**
   * URI of the Google-managed service endpoint network (if relevant). Format:
   * `projects/{project}/global/networks/{network}`
   *
   * @param string $networkUri
   */
  public function setNetworkUri($networkUri)
  {
    $this->networkUri = $networkUri;
  }
  /**
   * @return string
   */
  public function getNetworkUri()
  {
    return $this->networkUri;
  }
  /**
   * Type of a Google-managed service.
   *
   * Accepted values: SERVICE_TYPE_UNSPECIFIED, CLOUD_SQL,
   * GKE_CLUSTER_CONTROL_PLANE, REDIS_CLUSTER, REDIS_INSTANCE,
   * DMS_PRIVATE_CONNECTION, DATASTREAM_PRIVATE_CONNECTION
   *
   * @param self::SERVICE_TYPE_* $serviceType
   */
  public function setServiceType($serviceType)
  {
    $this->serviceType = $serviceType;
  }
  /**
   * @return self::SERVICE_TYPE_*
   */
  public function getServiceType()
  {
    return $this->serviceType;
  }
  /**
   * URI of the Google-managed service. For example: *
   * `"projects/{project}/instances/{instance}"` (Cloud SQL) *
   * `"projects/{project}/locations/{location}/instances/{instance}"` (Redis
   * Instance)
   *
   * @param string $serviceUri
   */
  public function setServiceUri($serviceUri)
  {
    $this->serviceUri = $serviceUri;
  }
  /**
   * @return string
   */
  public function getServiceUri()
  {
    return $this->serviceUri;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleManagedServiceInfo::class, 'Google_Service_NetworkManagement_GoogleManagedServiceInfo');
