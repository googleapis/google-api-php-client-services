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

class GoogleCloudApigeeV1ClientAuth extends \Google\Collection
{
  /**
   * Not specified. Rejected.
   */
  public const METHOD_METHOD_UNSPECIFIED = 'METHOD_UNSPECIFIED';
  /**
   * HTTP Basic with `client_id` and `client_secret`.
   */
  public const METHOD_CLIENT_SECRET_BASIC = 'CLIENT_SECRET_BASIC';
  /**
   * Form-encoded `client_id` and `client_secret`.
   */
  public const METHOD_CLIENT_SECRET_POST = 'CLIENT_SECRET_POST';
  /**
   * RFC 7523 `client_assertion` signed by Cloud KMS.
   */
  public const METHOD_PRIVATE_KEY_JWT = 'PRIVATE_KEY_JWT';
  /**
   * RFC 8705 mTLS client certificate.
   */
  public const METHOD_TLS_CLIENT_AUTH = 'TLS_CLIENT_AUTH';
  /**
   * Google-signed ID token as `client_assertion`.
   */
  public const METHOD_WORKLOAD_IDENTITY_FEDERATION = 'WORKLOAD_IDENTITY_FEDERATION';
  protected $collection_key = 'caCertificates';
  /**
   * Optional. `WORKLOAD_IDENTITY_FEDERATION` only. The Google ID token's `aud`.
   * Defaults to `api://AzureADTokenExchange`, the Microsoft Entra ID value, so
   * the default is meaningful only for `ENTRA_OBO`. With `TOKEN_EXCHANGE` or
   * `CLIENT_CREDENTIALS`, set `audience` explicitly.
   *
   * @var string
   */
  public $audience;
  /**
   * Optional. PEM CA certificates trusted for the token endpoint, in addition
   * to public roots.
   *
   * @var string[]
   */
  public $caCertificates;
  /**
   * Required. The OAuth client ID.
   *
   * @var string
   */
  public $clientId;
  /**
   * Optional. Required for `CLIENT_SECRET_*`. Format:
   * `projects/secrets/versions`.
   *
   * @var string
   */
  public $clientSecret;
  /**
   * Optional. Overrides the AuthProvider's `google_identity` for this step.
   *
   * @var string
   */
  public $gcpServiceAccount;
  /**
   * Required. The client authentication method.
   *
   * @var string
   */
  public $method;
  protected $signingKeyType = GoogleCloudApigeeV1SigningKey::class;
  protected $signingKeyDataType = '';
  /**
   * Optional. Required for `TLS_CLIENT_AUTH`. Secret version holding the PEM
   * certificate chain.
   *
   * @var string
   */
  public $tlsClientCertificate;
  /**
   * Optional. Required for `TLS_CLIENT_AUTH`. Secret version holding the PEM
   * private key.
   *
   * @var string
   */
  public $tlsClientKey;

  /**
   * Optional. `WORKLOAD_IDENTITY_FEDERATION` only. The Google ID token's `aud`.
   * Defaults to `api://AzureADTokenExchange`, the Microsoft Entra ID value, so
   * the default is meaningful only for `ENTRA_OBO`. With `TOKEN_EXCHANGE` or
   * `CLIENT_CREDENTIALS`, set `audience` explicitly.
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
   * Optional. PEM CA certificates trusted for the token endpoint, in addition
   * to public roots.
   *
   * @param string[] $caCertificates
   */
  public function setCaCertificates($caCertificates)
  {
    $this->caCertificates = $caCertificates;
  }
  /**
   * @return string[]
   */
  public function getCaCertificates()
  {
    return $this->caCertificates;
  }
  /**
   * Required. The OAuth client ID.
   *
   * @param string $clientId
   */
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  /**
   * @return string
   */
  public function getClientId()
  {
    return $this->clientId;
  }
  /**
   * Optional. Required for `CLIENT_SECRET_*`. Format:
   * `projects/secrets/versions`.
   *
   * @param string $clientSecret
   */
  public function setClientSecret($clientSecret)
  {
    $this->clientSecret = $clientSecret;
  }
  /**
   * @return string
   */
  public function getClientSecret()
  {
    return $this->clientSecret;
  }
  /**
   * Optional. Overrides the AuthProvider's `google_identity` for this step.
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
   * Required. The client authentication method.
   *
   * Accepted values: METHOD_UNSPECIFIED, CLIENT_SECRET_BASIC,
   * CLIENT_SECRET_POST, PRIVATE_KEY_JWT, TLS_CLIENT_AUTH,
   * WORKLOAD_IDENTITY_FEDERATION
   *
   * @param self::METHOD_* $method
   */
  public function setMethod($method)
  {
    $this->method = $method;
  }
  /**
   * @return self::METHOD_*
   */
  public function getMethod()
  {
    return $this->method;
  }
  /**
   * Optional. Required for `PRIVATE_KEY_JWT`.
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
   * Optional. Required for `TLS_CLIENT_AUTH`. Secret version holding the PEM
   * certificate chain.
   *
   * @param string $tlsClientCertificate
   */
  public function setTlsClientCertificate($tlsClientCertificate)
  {
    $this->tlsClientCertificate = $tlsClientCertificate;
  }
  /**
   * @return string
   */
  public function getTlsClientCertificate()
  {
    return $this->tlsClientCertificate;
  }
  /**
   * Optional. Required for `TLS_CLIENT_AUTH`. Secret version holding the PEM
   * private key.
   *
   * @param string $tlsClientKey
   */
  public function setTlsClientKey($tlsClientKey)
  {
    $this->tlsClientKey = $tlsClientKey;
  }
  /**
   * @return string
   */
  public function getTlsClientKey()
  {
    return $this->tlsClientKey;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudApigeeV1ClientAuth::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ClientAuth');
