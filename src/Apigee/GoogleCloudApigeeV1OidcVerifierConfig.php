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

class GoogleCloudApigeeV1OidcVerifierConfig extends \Google\Collection
{
  protected $collection_key = 'requiredIssuers';
  protected $apiKeyBindingType = GoogleCloudApigeeV1ApiKeyBinding::class;
  protected $apiKeyBindingDataType = '';
  protected $claimMappingsType = GoogleCloudApigeeV1ClaimMappings::class;
  protected $claimMappingsDataType = '';
  /**
   * Optional. Allowed clock skew for `exp`, `nbf` and `iat`. Defaults to 60s;
   * at most 300s.
   *
   * @var string
   */
  public $clockSkew;
  /**
   * Required. URL of the IdP's OIDC discovery document. Must be HTTPS.
   *
   * @var string
   */
  public $discoveryUri;
  /**
   * Optional. Accepted `aud` values, at most 20. A proxy can override them with
   * ``.
   *
   * @var string[]
   */
  public $expectedAudiences;
  /**
   * Required. Accepted `iss` values.
   *
   * @var string[]
   */
  public $requiredIssuers;

  /**
   * Optional. If set, resolves the caller's app (Developer App or AppGroup app)
   * from a token claim (the app-centric model). If unset, API Products match
   * through `identityBindings` (the app-less model).
   *
   * @param GoogleCloudApigeeV1ApiKeyBinding $apiKeyBinding
   */
  public function setApiKeyBinding(GoogleCloudApigeeV1ApiKeyBinding $apiKeyBinding)
  {
    $this->apiKeyBinding = $apiKeyBinding;
  }
  /**
   * @return GoogleCloudApigeeV1ApiKeyBinding
   */
  public function getApiKeyBinding()
  {
    return $this->apiKeyBinding;
  }
  /**
   * Required. Maps IdP claims to `identity.*` flow variables.
   *
   * @param GoogleCloudApigeeV1ClaimMappings $claimMappings
   */
  public function setClaimMappings(GoogleCloudApigeeV1ClaimMappings $claimMappings)
  {
    $this->claimMappings = $claimMappings;
  }
  /**
   * @return GoogleCloudApigeeV1ClaimMappings
   */
  public function getClaimMappings()
  {
    return $this->claimMappings;
  }
  /**
   * Optional. Allowed clock skew for `exp`, `nbf` and `iat`. Defaults to 60s;
   * at most 300s.
   *
   * @param string $clockSkew
   */
  public function setClockSkew($clockSkew)
  {
    $this->clockSkew = $clockSkew;
  }
  /**
   * @return string
   */
  public function getClockSkew()
  {
    return $this->clockSkew;
  }
  /**
   * Required. URL of the IdP's OIDC discovery document. Must be HTTPS.
   *
   * @param string $discoveryUri
   */
  public function setDiscoveryUri($discoveryUri)
  {
    $this->discoveryUri = $discoveryUri;
  }
  /**
   * @return string
   */
  public function getDiscoveryUri()
  {
    return $this->discoveryUri;
  }
  /**
   * Optional. Accepted `aud` values, at most 20. A proxy can override them with
   * ``.
   *
   * @param string[] $expectedAudiences
   */
  public function setExpectedAudiences($expectedAudiences)
  {
    $this->expectedAudiences = $expectedAudiences;
  }
  /**
   * @return string[]
   */
  public function getExpectedAudiences()
  {
    return $this->expectedAudiences;
  }
  /**
   * Required. Accepted `iss` values.
   *
   * @param string[] $requiredIssuers
   */
  public function setRequiredIssuers($requiredIssuers)
  {
    $this->requiredIssuers = $requiredIssuers;
  }
  /**
   * @return string[]
   */
  public function getRequiredIssuers()
  {
    return $this->requiredIssuers;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudApigeeV1OidcVerifierConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1OidcVerifierConfig');
