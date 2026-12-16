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

namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ComputeAuthProvidersResponse extends \Google\Collection
{
  protected $collection_key = 'authProviders';
  protected $authProvidersType = GoogleCloudApigeeV1ComputeAuthProvidersResponseComputedAuthProvider::class;
  protected $authProvidersDataType = 'array';
  /**
   * Opaque unique identifier for the state described by this response.
   *
   * @var string
   */
  public $etag;
  /**
   * The response data were up-to-date as of this time.
   *
   * @var string
   */
  public $readTime;
  /**
   * True if the request `etag` matched the current state, in which case
   * `auth_providers` is empty.
   *
   * @var bool
   */
  public $unchanged;

  /**
   * All AuthProviders in the project and location. Empty when `unchanged` is
   * true.
   *
   * @param GoogleCloudApigeeV1ComputeAuthProvidersResponseComputedAuthProvider[] $authProviders
   */
  public function setAuthProviders($authProviders)
  {
    $this->authProviders = $authProviders;
  }
  /**
   * @return GoogleCloudApigeeV1ComputeAuthProvidersResponseComputedAuthProvider[]
   */
  public function getAuthProviders()
  {
    return $this->authProviders;
  }
  /**
   * Opaque unique identifier for the state described by this response.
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
   * The response data were up-to-date as of this time.
   *
   * @param string $readTime
   */
  public function setReadTime($readTime)
  {
    $this->readTime = $readTime;
  }
  /**
   * @return string
   */
  public function getReadTime()
  {
    return $this->readTime;
  }
  /**
   * True if the request `etag` matched the current state, in which case
   * `auth_providers` is empty.
   *
   * @param bool $unchanged
   */
  public function setUnchanged($unchanged)
  {
    $this->unchanged = $unchanged;
  }
  /**
   * @return bool
   */
  public function getUnchanged()
  {
    return $this->unchanged;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudApigeeV1ComputeAuthProvidersResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ComputeAuthProvidersResponse');
