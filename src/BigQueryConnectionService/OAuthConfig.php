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

namespace Google\Service\BigQueryConnectionService;

class OAuthConfig extends \Google\Collection
{
  /**
   * Indicates that no grant type is specified (`GRANT_TYPE_UNSPECIFIED`).
   * Defaults to `AUTHORIZATION_CODE`.
   */
  public const GRANT_TYPE_GRANT_TYPE_UNSPECIFIED = 'GRANT_TYPE_UNSPECIFIED';
  /**
   * Standard OAuth 2.0 Authorization Code grant flow (per-user 3-legged OAuth).
   * Each user who uses the connection must complete a one-time OAuth consent
   * flow (see `OAuthConfig.consent_url`), and requests to the remote service
   * are authenticated using that individual user's OAuth credentials.
   */
  public const GRANT_TYPE_AUTHORIZATION_CODE = 'AUTHORIZATION_CODE';
  /**
   * OAuth 2.0 Client Credentials grant flow (machine-to-machine, 2-legged
   * OAuth). BigQuery authenticates to the remote service as the configured
   * OAuth client application (`client_id`) rather than on behalf of individual
   * users. No per-user consent is required; all users of the connection share
   * the same application identity.
   */
  public const GRANT_TYPE_CLIENT_CREDENTIALS = 'CLIENT_CREDENTIALS';
  protected $collection_key = 'scopes';
  /**
   * Optional. The OAuth 2.0 authorization endpoint URL of the external identity
   * provider (for example,
   * `https://login.microsoftonline.com/{tenant}/oauth2/v2.0/authorize` or
   * `https://github.com/login/oauth/authorize?allow_signup=true`), where users
   * are directed to grant consent. This URL can include query parameters
   * required or supported by the identity provider (for example,
   * `?prompt=consent`, `?access_type=offline`, or `?allow_signup=true`).
   * Required when connecting to a third-party service with `grant_type` set to
   * `AUTHORIZATION_CODE`. Omit for Google (`*.googleapis.com`) services or when
   * `grant_type` is `CLIENT_CREDENTIALS`. Unlike `consent_url` (which is an
   * output-only, per-user link containing dynamic session parameters), this
   * field is the static endpoint URL configured by the connection
   * administrator.
   *
   * @var string
   */
  public $authorizationUrl;
  /**
   * Optional. The OAuth 2.0 client ID issued by the external identity provider
   * when registering the OAuth application. Required when connecting to a
   * third-party service (for both `AUTHORIZATION_CODE` and `CLIENT_CREDENTIALS`
   * grant types). Omit for Google (`*.googleapis.com`) services.
   *
   * @var string
   */
  public $clientId;
  /**
   * Optional. Input only. The plaintext OAuth 2.0 client secret corresponding
   * to `client_id`. This value is write-only: it is securely stored for token
   * exchanges and is never returned in read responses (see `client_secret_set`
   * to check whether a secret has been configured). Required for third-party
   * services unless `client_secret_version` is specified instead. Mutually
   * exclusive with `client_secret_version`.
   *
   * @var string
   */
  public $clientSecret;
  /**
   * Output only. Indicates whether a `client_secret` has been configured on
   * this connection (since `client_secret` itself is input-only and omitted
   * from read responses).
   *
   * @var bool
   */
  public $clientSecretSet;
  /**
   * Optional. The Secret Manager resource name of a secret version containing
   * the OAuth 2.0 client secret corresponding to `client_id`. Format:
   * `projects/{project}/secrets/{secret}/versions/{version}` Use this field
   * instead of `client_secret` to manage and rotate the client secret in your
   * own Secret Manager project. Mutually exclusive with `client_secret`.
   *
   * @var string
   */
  public $clientSecretVersion;
  /**
   * Output only. The per-user OAuth 2.0 consent URL that the caller must visit
   * in a browser to grant consent for this connection. This field is
   * dynamically computed for the calling principal on
   * `ConnectionService.GetConnection` and is not persisted on the connection.
   * It is populated only when the connection's `grant_type` requires per-user
   * consent.
   *
   * @var string
   */
  public $consentUrl;
  /**
   * Optional. The OAuth 2.0 grant type that determines how credentials are
   * obtained and whose identity is presented to the remote service. If omitted
   * or set to `GRANT_TYPE_UNSPECIFIED`, defaults to `AUTHORIZATION_CODE`.
   *
   * @var string
   */
  public $grantType;
  /**
   * Output only. The OAuth 2.0 redirect URI (callback URL) generated by
   * BigQuery for this connection. Populated when connecting to a third-party
   * service with `grant_type` set to `AUTHORIZATION_CODE`. The connection
   * administrator must register this URL as an allowed redirect URI in their
   * third-party OAuth application settings so that the identity provider can
   * redirect users back to Google Cloud after they grant consent via
   * `consent_url`.
   *
   * @var string
   */
  public $redirectUrl;
  /**
   * Optional. The OAuth 2.0 scopes to request from the authorization server
   * when obtaining credentials (for example,
   * `https://www.googleapis.com/auth/drive.readonly`). When per-user consent is
   * required, the user is prompted to grant the union of these scopes on the
   * authorization server's consent screen.
   *
   * @var string[]
   */
  public $scopes;
  /**
   * Optional. The OAuth 2.0 token endpoint URL of the external identity
   * provider (for example,
   * `https://login.microsoftonline.com/{tenant}/oauth2/v2.0/token`), used to
   * exchange authorization codes or client credentials for access tokens.
   * Required when connecting to a third-party service (for both
   * `AUTHORIZATION_CODE` and `CLIENT_CREDENTIALS` grant types). Omit for Google
   * (`*.googleapis.com`) services, which use Google's built-in OAuth endpoints
   * automatically.
   *
   * @var string
   */
  public $tokenUrl;

  /**
   * Optional. The OAuth 2.0 authorization endpoint URL of the external identity
   * provider (for example,
   * `https://login.microsoftonline.com/{tenant}/oauth2/v2.0/authorize` or
   * `https://github.com/login/oauth/authorize?allow_signup=true`), where users
   * are directed to grant consent. This URL can include query parameters
   * required or supported by the identity provider (for example,
   * `?prompt=consent`, `?access_type=offline`, or `?allow_signup=true`).
   * Required when connecting to a third-party service with `grant_type` set to
   * `AUTHORIZATION_CODE`. Omit for Google (`*.googleapis.com`) services or when
   * `grant_type` is `CLIENT_CREDENTIALS`. Unlike `consent_url` (which is an
   * output-only, per-user link containing dynamic session parameters), this
   * field is the static endpoint URL configured by the connection
   * administrator.
   *
   * @param string $authorizationUrl
   */
  public function setAuthorizationUrl($authorizationUrl)
  {
    $this->authorizationUrl = $authorizationUrl;
  }
  /**
   * @return string
   */
  public function getAuthorizationUrl()
  {
    return $this->authorizationUrl;
  }
  /**
   * Optional. The OAuth 2.0 client ID issued by the external identity provider
   * when registering the OAuth application. Required when connecting to a
   * third-party service (for both `AUTHORIZATION_CODE` and `CLIENT_CREDENTIALS`
   * grant types). Omit for Google (`*.googleapis.com`) services.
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
   * Optional. Input only. The plaintext OAuth 2.0 client secret corresponding
   * to `client_id`. This value is write-only: it is securely stored for token
   * exchanges and is never returned in read responses (see `client_secret_set`
   * to check whether a secret has been configured). Required for third-party
   * services unless `client_secret_version` is specified instead. Mutually
   * exclusive with `client_secret_version`.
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
   * Output only. Indicates whether a `client_secret` has been configured on
   * this connection (since `client_secret` itself is input-only and omitted
   * from read responses).
   *
   * @param bool $clientSecretSet
   */
  public function setClientSecretSet($clientSecretSet)
  {
    $this->clientSecretSet = $clientSecretSet;
  }
  /**
   * @return bool
   */
  public function getClientSecretSet()
  {
    return $this->clientSecretSet;
  }
  /**
   * Optional. The Secret Manager resource name of a secret version containing
   * the OAuth 2.0 client secret corresponding to `client_id`. Format:
   * `projects/{project}/secrets/{secret}/versions/{version}` Use this field
   * instead of `client_secret` to manage and rotate the client secret in your
   * own Secret Manager project. Mutually exclusive with `client_secret`.
   *
   * @param string $clientSecretVersion
   */
  public function setClientSecretVersion($clientSecretVersion)
  {
    $this->clientSecretVersion = $clientSecretVersion;
  }
  /**
   * @return string
   */
  public function getClientSecretVersion()
  {
    return $this->clientSecretVersion;
  }
  /**
   * Output only. The per-user OAuth 2.0 consent URL that the caller must visit
   * in a browser to grant consent for this connection. This field is
   * dynamically computed for the calling principal on
   * `ConnectionService.GetConnection` and is not persisted on the connection.
   * It is populated only when the connection's `grant_type` requires per-user
   * consent.
   *
   * @param string $consentUrl
   */
  public function setConsentUrl($consentUrl)
  {
    $this->consentUrl = $consentUrl;
  }
  /**
   * @return string
   */
  public function getConsentUrl()
  {
    return $this->consentUrl;
  }
  /**
   * Optional. The OAuth 2.0 grant type that determines how credentials are
   * obtained and whose identity is presented to the remote service. If omitted
   * or set to `GRANT_TYPE_UNSPECIFIED`, defaults to `AUTHORIZATION_CODE`.
   *
   * Accepted values: GRANT_TYPE_UNSPECIFIED, AUTHORIZATION_CODE,
   * CLIENT_CREDENTIALS
   *
   * @param self::GRANT_TYPE_* $grantType
   */
  public function setGrantType($grantType)
  {
    $this->grantType = $grantType;
  }
  /**
   * @return self::GRANT_TYPE_*
   */
  public function getGrantType()
  {
    return $this->grantType;
  }
  /**
   * Output only. The OAuth 2.0 redirect URI (callback URL) generated by
   * BigQuery for this connection. Populated when connecting to a third-party
   * service with `grant_type` set to `AUTHORIZATION_CODE`. The connection
   * administrator must register this URL as an allowed redirect URI in their
   * third-party OAuth application settings so that the identity provider can
   * redirect users back to Google Cloud after they grant consent via
   * `consent_url`.
   *
   * @param string $redirectUrl
   */
  public function setRedirectUrl($redirectUrl)
  {
    $this->redirectUrl = $redirectUrl;
  }
  /**
   * @return string
   */
  public function getRedirectUrl()
  {
    return $this->redirectUrl;
  }
  /**
   * Optional. The OAuth 2.0 scopes to request from the authorization server
   * when obtaining credentials (for example,
   * `https://www.googleapis.com/auth/drive.readonly`). When per-user consent is
   * required, the user is prompted to grant the union of these scopes on the
   * authorization server's consent screen.
   *
   * @param string[] $scopes
   */
  public function setScopes($scopes)
  {
    $this->scopes = $scopes;
  }
  /**
   * @return string[]
   */
  public function getScopes()
  {
    return $this->scopes;
  }
  /**
   * Optional. The OAuth 2.0 token endpoint URL of the external identity
   * provider (for example,
   * `https://login.microsoftonline.com/{tenant}/oauth2/v2.0/token`), used to
   * exchange authorization codes or client credentials for access tokens.
   * Required when connecting to a third-party service (for both
   * `AUTHORIZATION_CODE` and `CLIENT_CREDENTIALS` grant types). Omit for Google
   * (`*.googleapis.com`) services, which use Google's built-in OAuth endpoints
   * automatically.
   *
   * @param string $tokenUrl
   */
  public function setTokenUrl($tokenUrl)
  {
    $this->tokenUrl = $tokenUrl;
  }
  /**
   * @return string
   */
  public function getTokenUrl()
  {
    return $this->tokenUrl;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(OAuthConfig::class, 'Google_Service_BigQueryConnectionService_OAuthConfig');
