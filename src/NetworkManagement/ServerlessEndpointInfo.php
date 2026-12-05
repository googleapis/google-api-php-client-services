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

class ServerlessEndpointInfo extends \Google\Model
{
  /**
   * Unused default value.
   */
  public const ENDPOINT_TYPE_SERVERLESS_ENDPOINT_TYPE_UNSPECIFIED = 'SERVERLESS_ENDPOINT_TYPE_UNSPECIFIED';
  /**
   * Cloud Run worker pool revision.
   */
  public const ENDPOINT_TYPE_CLOUD_RUN_WORKER_POOL_REVISION = 'CLOUD_RUN_WORKER_POOL_REVISION';
  /**
   * Type of the serverless endpoint.
   *
   * @var string
   */
  public $endpointType;
  /**
   * IP address of the serverless endpoint.
   *
   * @var string
   */
  public $ipAddress;
  /**
   * URI of the serverless endpoint network. Format:
   * `projects/{project}/global/networks/{network}`
   *
   * @var string
   */
  public $networkUri;
  /**
   * URI of the serverless endpoint. Currently only Cloud Run worker pool
   * revisions are supported, in format:
   * `projects/{project}/locations/{location}/revisions/{revision}`
   *
   * @var string
   */
  public $uri;
  /**
   * URI of the worker pool that is parent to the revision (if relevant).
   *
   * @var string
   */
  public $workerPoolUri;

  /**
   * Type of the serverless endpoint.
   *
   * Accepted values: SERVERLESS_ENDPOINT_TYPE_UNSPECIFIED,
   * CLOUD_RUN_WORKER_POOL_REVISION
   *
   * @param self::ENDPOINT_TYPE_* $endpointType
   */
  public function setEndpointType($endpointType)
  {
    $this->endpointType = $endpointType;
  }
  /**
   * @return self::ENDPOINT_TYPE_*
   */
  public function getEndpointType()
  {
    return $this->endpointType;
  }
  /**
   * IP address of the serverless endpoint.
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
   * URI of the serverless endpoint network. Format:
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
   * URI of the serverless endpoint. Currently only Cloud Run worker pool
   * revisions are supported, in format:
   * `projects/{project}/locations/{location}/revisions/{revision}`
   *
   * @param string $uri
   */
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  /**
   * @return string
   */
  public function getUri()
  {
    return $this->uri;
  }
  /**
   * URI of the worker pool that is parent to the revision (if relevant).
   *
   * @param string $workerPoolUri
   */
  public function setWorkerPoolUri($workerPoolUri)
  {
    $this->workerPoolUri = $workerPoolUri;
  }
  /**
   * @return string
   */
  public function getWorkerPoolUri()
  {
    return $this->workerPoolUri;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ServerlessEndpointInfo::class, 'Google_Service_NetworkManagement_ServerlessEndpointInfo');
