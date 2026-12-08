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

namespace Google\Service\AgentIdentity;

class ApiKeyParams extends \Google\Model
{
  /**
   * Optional. Input only. The API key for this auth provider.
   *
   * @var string
   */
  public $apiKey;
  /**
   * Optional. Secret Manager secret version for the API key. This field is
   * mutually exclusive with `api_key`. If both are provided, the request will
   * fail.
   *
   * @var string
   */
  public $apiKeySecretVersion;

  /**
   * Optional. Input only. The API key for this auth provider.
   *
   * @param string $apiKey
   */
  public function setApiKey($apiKey)
  {
    $this->apiKey = $apiKey;
  }
  /**
   * @return string
   */
  public function getApiKey()
  {
    return $this->apiKey;
  }
  /**
   * Optional. Secret Manager secret version for the API key. This field is
   * mutually exclusive with `api_key`. If both are provided, the request will
   * fail.
   *
   * @param string $apiKeySecretVersion
   */
  public function setApiKeySecretVersion($apiKeySecretVersion)
  {
    $this->apiKeySecretVersion = $apiKeySecretVersion;
  }
  /**
   * @return string
   */
  public function getApiKeySecretVersion()
  {
    return $this->apiKeySecretVersion;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ApiKeyParams::class, 'Google_Service_AgentIdentity_ApiKeyParams');
