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

class GoogleCloudApigeeV1AuthProvider extends \Google\Collection
{
  protected $collection_key = 'defaultScopes';
  protected $awsIamConfigType = GoogleCloudApigeeV1AwsIamConfig::class;
  protected $awsIamConfigDataType = '';
  protected $cachingType = GoogleCloudApigeeV1Caching::class;
  protected $cachingDataType = '';
  protected $clientCredentialsConfigType = GoogleCloudApigeeV1ClientCredentialsConfig::class;
  protected $clientCredentialsConfigDataType = '';
  /**
   * Output only. Creation time.
   *
   * @var string
   */
  public $createTime;
  /**
   * Optional. Egress only. OAuth scopes requested when the binding names none.
   *
   * @var string[]
   */
  public $defaultScopes;
  protected $deliveryType = GoogleCloudApigeeV1Delivery::class;
  protected $deliveryDataType = '';
  /**
   * Optional. Description, at most 1024 characters.
   *
   * @var string
   */
  public $description;
  /**
   * Optional. Human-readable name, at most 63 characters.
   *
   * @var string
   */
  public $displayName;
  protected $entraOboConfigType = GoogleCloudApigeeV1EntraOboConfig::class;
  protected $entraOboConfigDataType = '';
  protected $gatewayServiceAccountType = GoogleProtobufEmpty::class;
  protected $gatewayServiceAccountDataType = '';
  /**
   * Email of a service account that the runtime acts as.
   *
   * @var string
   */
  public $gcpServiceAccount;
  protected $jwtBearerAssertionConfigType = GoogleCloudApigeeV1JwtBearerAssertionConfig::class;
  protected $jwtBearerAssertionConfigDataType = '';
  /**
   * Identifier. Format:
   * `projects/{project}/locations/{location}/authProviders/{auth_provider}`.
   *
   * @var string
   */
  public $name;
  protected $oidcVerifierConfigType = GoogleCloudApigeeV1OidcVerifierConfig::class;
  protected $oidcVerifierConfigDataType = '';
  protected $staticSecretConfigType = GoogleCloudApigeeV1StaticSecretConfig::class;
  protected $staticSecretConfigDataType = '';
  protected $tokenExchangeConfigType = GoogleCloudApigeeV1TokenExchangeConfig::class;
  protected $tokenExchangeConfigDataType = '';
  /**
   * Output only. Last update time.
   *
   * @var string
   */
  public $updateTime;

  /**
   * Configuration for `AWS_IAM`.
   *
   * @param GoogleCloudApigeeV1AwsIamConfig $awsIamConfig
   */
  public function setAwsIamConfig(GoogleCloudApigeeV1AwsIamConfig $awsIamConfig)
  {
    $this->awsIamConfig = $awsIamConfig;
  }
  /**
   * @return GoogleCloudApigeeV1AwsIamConfig
   */
  public function getAwsIamConfig()
  {
    return $this->awsIamConfig;
  }
  /**
   * Optional. Egress only. How runtimes cache the credential.
   *
   * @param GoogleCloudApigeeV1Caching $caching
   */
  public function setCaching(GoogleCloudApigeeV1Caching $caching)
  {
    $this->caching = $caching;
  }
  /**
   * @return GoogleCloudApigeeV1Caching
   */
  public function getCaching()
  {
    return $this->caching;
  }
  /**
   * Configuration for `CLIENT_CREDENTIALS`.
   *
   * @param GoogleCloudApigeeV1ClientCredentialsConfig $clientCredentialsConfig
   */
  public function setClientCredentialsConfig(GoogleCloudApigeeV1ClientCredentialsConfig $clientCredentialsConfig)
  {
    $this->clientCredentialsConfig = $clientCredentialsConfig;
  }
  /**
   * @return GoogleCloudApigeeV1ClientCredentialsConfig
   */
  public function getClientCredentialsConfig()
  {
    return $this->clientCredentialsConfig;
  }
  /**
   * Output only. Creation time.
   *
   * @param string $createTime
   */
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  /**
   * @return string
   */
  public function getCreateTime()
  {
    return $this->createTime;
  }
  /**
   * Optional. Egress only. OAuth scopes requested when the binding names none.
   *
   * @param string[] $defaultScopes
   */
  public function setDefaultScopes($defaultScopes)
  {
    $this->defaultScopes = $defaultScopes;
  }
  /**
   * @return string[]
   */
  public function getDefaultScopes()
  {
    return $this->defaultScopes;
  }
  /**
   * Optional. Egress only. How the credential is written onto the outbound
   * request.
   *
   * @param GoogleCloudApigeeV1Delivery $delivery
   */
  public function setDelivery(GoogleCloudApigeeV1Delivery $delivery)
  {
    $this->delivery = $delivery;
  }
  /**
   * @return GoogleCloudApigeeV1Delivery
   */
  public function getDelivery()
  {
    return $this->delivery;
  }
  /**
   * Optional. Description, at most 1024 characters.
   *
   * @param string $description
   */
  public function setDescription($description)
  {
    $this->description = $description;
  }
  /**
   * @return string
   */
  public function getDescription()
  {
    return $this->description;
  }
  /**
   * Optional. Human-readable name, at most 63 characters.
   *
   * @param string $displayName
   */
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  /**
   * @return string
   */
  public function getDisplayName()
  {
    return $this->displayName;
  }
  /**
   * Configuration for `ENTRA_OBO`.
   *
   * @param GoogleCloudApigeeV1EntraOboConfig $entraOboConfig
   */
  public function setEntraOboConfig(GoogleCloudApigeeV1EntraOboConfig $entraOboConfig)
  {
    $this->entraOboConfig = $entraOboConfig;
  }
  /**
   * @return GoogleCloudApigeeV1EntraOboConfig
   */
  public function getEntraOboConfig()
  {
    return $this->entraOboConfig;
  }
  /**
   * Present to use the deployment service account of the proxy or shared flow
   * that holds the binding. A shared flow never falls back to the calling
   * proxy's service account.
   *
   * @param GoogleProtobufEmpty $gatewayServiceAccount
   */
  public function setGatewayServiceAccount(GoogleProtobufEmpty $gatewayServiceAccount)
  {
    $this->gatewayServiceAccount = $gatewayServiceAccount;
  }
  /**
   * @return GoogleProtobufEmpty
   */
  public function getGatewayServiceAccount()
  {
    return $this->gatewayServiceAccount;
  }
  /**
   * Email of a service account that the runtime acts as.
   *
   * @param string $gcpServiceAccount
   */
  public function setGcpServiceAccount($gcpServiceAccount)
  {
    $this->gcpServiceAccount = $gcpServiceAccount;
  }
  /**
   * @return string
   */
  public function getGcpServiceAccount()
  {
    return $this->gcpServiceAccount;
  }
  /**
   * Configuration for `JWT_BEARER_ASSERTION`.
   *
   * @param GoogleCloudApigeeV1JwtBearerAssertionConfig $jwtBearerAssertionConfig
   */
  public function setJwtBearerAssertionConfig(GoogleCloudApigeeV1JwtBearerAssertionConfig $jwtBearerAssertionConfig)
  {
    $this->jwtBearerAssertionConfig = $jwtBearerAssertionConfig;
  }
  /**
   * @return GoogleCloudApigeeV1JwtBearerAssertionConfig
   */
  public function getJwtBearerAssertionConfig()
  {
    return $this->jwtBearerAssertionConfig;
  }
  /**
   * Identifier. Format:
   * `projects/{project}/locations/{location}/authProviders/{auth_provider}`.
   *
   * @param string $name
   */
  public function setName($name)
  {
    $this->name = $name;
  }
  /**
   * @return string
   */
  public function getName()
  {
    return $this->name;
  }
  /**
   * Configuration for `OIDC_VERIFIER`.
   *
   * @param GoogleCloudApigeeV1OidcVerifierConfig $oidcVerifierConfig
   */
  public function setOidcVerifierConfig(GoogleCloudApigeeV1OidcVerifierConfig $oidcVerifierConfig)
  {
    $this->oidcVerifierConfig = $oidcVerifierConfig;
  }
  /**
   * @return GoogleCloudApigeeV1OidcVerifierConfig
   */
  public function getOidcVerifierConfig()
  {
    return $this->oidcVerifierConfig;
  }
  /**
   * Configuration for `STATIC_SECRET`.
   *
   * @param GoogleCloudApigeeV1StaticSecretConfig $staticSecretConfig
   */
  public function setStaticSecretConfig(GoogleCloudApigeeV1StaticSecretConfig $staticSecretConfig)
  {
    $this->staticSecretConfig = $staticSecretConfig;
  }
  /**
   * @return GoogleCloudApigeeV1StaticSecretConfig
   */
  public function getStaticSecretConfig()
  {
    return $this->staticSecretConfig;
  }
  /**
   * Configuration for `TOKEN_EXCHANGE`.
   *
   * @param GoogleCloudApigeeV1TokenExchangeConfig $tokenExchangeConfig
   */
  public function setTokenExchangeConfig(GoogleCloudApigeeV1TokenExchangeConfig $tokenExchangeConfig)
  {
    $this->tokenExchangeConfig = $tokenExchangeConfig;
  }
  /**
   * @return GoogleCloudApigeeV1TokenExchangeConfig
   */
  public function getTokenExchangeConfig()
  {
    return $this->tokenExchangeConfig;
  }
  /**
   * Output only. Last update time.
   *
   * @param string $updateTime
   */
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  /**
   * @return string
   */
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudApigeeV1AuthProvider::class, 'Google_Service_Apigee_GoogleCloudApigeeV1AuthProvider');
