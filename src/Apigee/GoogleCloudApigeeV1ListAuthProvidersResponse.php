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

class GoogleCloudApigeeV1ListAuthProvidersResponse extends \Google\Collection
{
  protected $collection_key = 'authProviders';
  protected $authProvidersType = GoogleCloudApigeeV1AuthProvider::class;
  protected $authProvidersDataType = 'array';
  /**
   * Token for the next page. Empty if there are no more pages.
   *
   * @var string
   */
  public $nextPageToken;

  /**
   * The AuthProviders.
   *
   * @param GoogleCloudApigeeV1AuthProvider[] $authProviders
   */
  public function setAuthProviders($authProviders)
  {
    $this->authProviders = $authProviders;
  }
  /**
   * @return GoogleCloudApigeeV1AuthProvider[]
   */
  public function getAuthProviders()
  {
    return $this->authProviders;
  }
  /**
   * Token for the next page. Empty if there are no more pages.
   *
   * @param string $nextPageToken
   */
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  /**
   * @return string
   */
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudApigeeV1ListAuthProvidersResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListAuthProvidersResponse');
