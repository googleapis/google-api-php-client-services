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

class GoogleCloudApigeeV1ClientCredentialsConfig extends \Google\Model
{
  protected $clientAuthType = GoogleCloudApigeeV1ClientAuth::class;
  protected $clientAuthDataType = '';
  /**
   * Required. The token endpoint URL. Must be HTTPS.
   *
   * @var string
   */
  public $tokenEndpoint;

  /**
   * Required. How Apigee authenticates to the token endpoint.
   *
   * @param GoogleCloudApigeeV1ClientAuth $clientAuth
   */
  public function setClientAuth(GoogleCloudApigeeV1ClientAuth $clientAuth)
  {
    $this->clientAuth = $clientAuth;
  }
  /**
   * @return GoogleCloudApigeeV1ClientAuth
   */
  public function getClientAuth()
  {
    return $this->clientAuth;
  }
  /**
   * Required. The token endpoint URL. Must be HTTPS.
   *
   * @param string $tokenEndpoint
   */
  public function setTokenEndpoint($tokenEndpoint)
  {
    $this->tokenEndpoint = $tokenEndpoint;
  }
  /**
   * @return string
   */
  public function getTokenEndpoint()
  {
    return $this->tokenEndpoint;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudApigeeV1ClientCredentialsConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ClientCredentialsConfig');
