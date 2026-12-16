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

class GoogleCloudApigeeV1TokenExchangeConfig extends \Google\Collection
{
  /**
   * Not specified. Rejected.
   */
  public const DELEGATION_MODE_DELEGATION_MODE_UNSPECIFIED = 'DELEGATION_MODE_UNSPECIFIED';
  /**
   * Sends `subject_token` only.
   */
  public const DELEGATION_MODE_IMPERSONATION = 'IMPERSONATION';
  /**
   * Also sends an `actor_token`, so the exchanged token carries an `act` claim
   * naming Apigee.
   */
  public const DELEGATION_MODE_DELEGATION = 'DELEGATION';
  /**
   * Defaults to `RFC8693`.
   */
  public const EXCHANGE_PROTOCOL_EXCHANGE_PROTOCOL_UNSPECIFIED = 'EXCHANGE_PROTOCOL_UNSPECIFIED';
  /**
   * RFC 8693 OAuth 2.0 Token Exchange.
   */
  public const EXCHANGE_PROTOCOL_RFC8693 = 'RFC8693';
  protected $collection_key = 'targetResources';
  /**
   * Optional. `DELEGATION` only. Service account for the actor token. Overrides
   * the AuthProvider's `google_identity`.
   *
   * @var string
   */
  public $actorServiceAccount;
  protected $clientAuthType = GoogleCloudApigeeV1ClientAuth::class;
  protected $clientAuthDataType = '';
  /**
   * Required. Delegation or impersonation.
   *
   * @var string
   */
  public $delegationMode;
  /**
   * Optional. The exchange protocol.
   *
   * @var string
   */
  public $exchangeProtocol;
  /**
   * Optional. RFC 8693 `requested_token_type`. Defaults to
   * `urn:ietf:params:oauth:token-type:access_token`.
   *
   * @var string
   */
  public $requestedTokenType;
  protected $subjectMappingType = GoogleCloudApigeeV1SubjectMapping::class;
  protected $subjectMappingDataType = '';
  /**
   * Optional. RFC 8693 `audience` parameter.
   *
   * @var string
   */
  public $targetAudience;
  /**
   * Optional. RFC 8693 / RFC 8707 `resource` parameters.
   *
   * @var string[]
   */
  public $targetResources;
  /**
   * Required. The token endpoint URL. Must be HTTPS.
   *
   * @var string
   */
  public $tokenEndpoint;

  /**
   * Optional. `DELEGATION` only. Service account for the actor token. Overrides
   * the AuthProvider's `google_identity`.
   *
   * @param string $actorServiceAccount
   */
  public function setActorServiceAccount($actorServiceAccount)
  {
    $this->actorServiceAccount = $actorServiceAccount;
  }
  /**
   * @return string
   */
  public function getActorServiceAccount()
  {
    return $this->actorServiceAccount;
  }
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
   * Required. Delegation or impersonation.
   *
   * Accepted values: DELEGATION_MODE_UNSPECIFIED, IMPERSONATION, DELEGATION
   *
   * @param self::DELEGATION_MODE_* $delegationMode
   */
  public function setDelegationMode($delegationMode)
  {
    $this->delegationMode = $delegationMode;
  }
  /**
   * @return self::DELEGATION_MODE_*
   */
  public function getDelegationMode()
  {
    return $this->delegationMode;
  }
  /**
   * Optional. The exchange protocol.
   *
   * Accepted values: EXCHANGE_PROTOCOL_UNSPECIFIED, RFC8693
   *
   * @param self::EXCHANGE_PROTOCOL_* $exchangeProtocol
   */
  public function setExchangeProtocol($exchangeProtocol)
  {
    $this->exchangeProtocol = $exchangeProtocol;
  }
  /**
   * @return self::EXCHANGE_PROTOCOL_*
   */
  public function getExchangeProtocol()
  {
    return $this->exchangeProtocol;
  }
  /**
   * Optional. RFC 8693 `requested_token_type`. Defaults to
   * `urn:ietf:params:oauth:token-type:access_token`.
   *
   * @param string $requestedTokenType
   */
  public function setRequestedTokenType($requestedTokenType)
  {
    $this->requestedTokenType = $requestedTokenType;
  }
  /**
   * @return string
   */
  public function getRequestedTokenType()
  {
    return $this->requestedTokenType;
  }
  /**
   * Required. How the user's subject is derived from the verified caller token.
   *
   * @param GoogleCloudApigeeV1SubjectMapping $subjectMapping
   */
  public function setSubjectMapping(GoogleCloudApigeeV1SubjectMapping $subjectMapping)
  {
    $this->subjectMapping = $subjectMapping;
  }
  /**
   * @return GoogleCloudApigeeV1SubjectMapping
   */
  public function getSubjectMapping()
  {
    return $this->subjectMapping;
  }
  /**
   * Optional. RFC 8693 `audience` parameter.
   *
   * @param string $targetAudience
   */
  public function setTargetAudience($targetAudience)
  {
    $this->targetAudience = $targetAudience;
  }
  /**
   * @return string
   */
  public function getTargetAudience()
  {
    return $this->targetAudience;
  }
  /**
   * Optional. RFC 8693 / RFC 8707 `resource` parameters.
   *
   * @param string[] $targetResources
   */
  public function setTargetResources($targetResources)
  {
    $this->targetResources = $targetResources;
  }
  /**
   * @return string[]
   */
  public function getTargetResources()
  {
    return $this->targetResources;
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
class_alias(GoogleCloudApigeeV1TokenExchangeConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1TokenExchangeConfig');
