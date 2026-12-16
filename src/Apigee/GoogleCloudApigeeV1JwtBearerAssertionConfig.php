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

class GoogleCloudApigeeV1JwtBearerAssertionConfig extends \Google\Model
{
  /**
   * Not specified. Rejected.
   */
  public const SUBJECT_STRATEGY_SUBJECT_STRATEGY_UNSPECIFIED = 'SUBJECT_STRATEGY_UNSPECIFIED';
  /**
   * From the caller's verified claim (user-delegated).
   */
  public const SUBJECT_STRATEGY_DYNAMIC_USER = 'DYNAMIC_USER';
  /**
   * The fixed `static_subject` (machine-to-machine).
   */
  public const SUBJECT_STRATEGY_STATIC_SERVICE_USER = 'STATIC_SERVICE_USER';
  /**
   * Required. The assertion's `aud`.
   *
   * @var string
   */
  public $audience;
  protected $clientAuthType = GoogleCloudApigeeV1ClientAuth::class;
  protected $clientAuthDataType = '';
  /**
   * Required. The assertion's `iss`, usually the backend's client ID.
   *
   * @var string
   */
  public $issuer;
  protected $signingKeyType = GoogleCloudApigeeV1SigningKey::class;
  protected $signingKeyDataType = '';
  /**
   * Optional. Required for `STATIC_SERVICE_USER`; rejected otherwise.
   *
   * @var string
   */
  public $staticSubject;
  protected $subjectMappingType = GoogleCloudApigeeV1SubjectMapping::class;
  protected $subjectMappingDataType = '';
  /**
   * Required. Where the assertion's `sub` comes from.
   *
   * @var string
   */
  public $subjectStrategy;
  /**
   * Required. The token endpoint URL. Must be HTTPS.
   *
   * @var string
   */
  public $tokenEndpoint;

  /**
   * Required. The assertion's `aud`.
   *
   * @param string $audience
   */
  public function setAudience($audience)
  {
    $this->audience = $audience;
  }
  /**
   * @return string
   */
  public function getAudience()
  {
    return $this->audience;
  }
  /**
   * Optional. How Apigee authenticates to the token endpoint, for token
   * endpoints that require client authentication alongside the assertion.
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
   * Required. The assertion's `iss`, usually the backend's client ID.
   *
   * @param string $issuer
   */
  public function setIssuer($issuer)
  {
    $this->issuer = $issuer;
  }
  /**
   * @return string
   */
  public function getIssuer()
  {
    return $this->issuer;
  }
  /**
   * Required. The Cloud KMS key that signs the assertion.
   *
   * @param GoogleCloudApigeeV1SigningKey $signingKey
   */
  public function setSigningKey(GoogleCloudApigeeV1SigningKey $signingKey)
  {
    $this->signingKey = $signingKey;
  }
  /**
   * @return GoogleCloudApigeeV1SigningKey
   */
  public function getSigningKey()
  {
    return $this->signingKey;
  }
  /**
   * Optional. Required for `STATIC_SERVICE_USER`; rejected otherwise.
   *
   * @param string $staticSubject
   */
  public function setStaticSubject($staticSubject)
  {
    $this->staticSubject = $staticSubject;
  }
  /**
   * @return string
   */
  public function getStaticSubject()
  {
    return $this->staticSubject;
  }
  /**
   * Optional. Required for `DYNAMIC_USER`; rejected otherwise.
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
   * Required. Where the assertion's `sub` comes from.
   *
   * Accepted values: SUBJECT_STRATEGY_UNSPECIFIED, DYNAMIC_USER,
   * STATIC_SERVICE_USER
   *
   * @param self::SUBJECT_STRATEGY_* $subjectStrategy
   */
  public function setSubjectStrategy($subjectStrategy)
  {
    $this->subjectStrategy = $subjectStrategy;
  }
  /**
   * @return self::SUBJECT_STRATEGY_*
   */
  public function getSubjectStrategy()
  {
    return $this->subjectStrategy;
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
class_alias(GoogleCloudApigeeV1JwtBearerAssertionConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1JwtBearerAssertionConfig');
