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

class GoogleCloudApigeeV1IdentityBinding extends \Google\Model
{
  /**
   * Required. Resource name of an AuthProvider in the organization's project.
   * Use the following structure in your request:
   * `projects/{project}/locations/{location}/authProviders/{auth_provider}`
   * Apigee does not check that the AuthProvider exists. A binding that names an
   * AuthProvider that does not exist never matches.
   *
   * @var string
   */
  public $authProvider;
  /**
   * Required. CEL expression that returns a boolean. The only variable is
   * `identity`, which has the fields `principal`, `clientId`, `displayName`,
   * `provider`, `issuer`, `team`, `groups`, `scopes`, and `custom`. For
   * example: `"admins" in identity.groups` The expression can have a maximum of
   * 4,096 characters and a maximum nesting depth of 32.
   *
   * @var string
   */
  public $match;

  /**
   * Required. Resource name of an AuthProvider in the organization's project.
   * Use the following structure in your request:
   * `projects/{project}/locations/{location}/authProviders/{auth_provider}`
   * Apigee does not check that the AuthProvider exists. A binding that names an
   * AuthProvider that does not exist never matches.
   *
   * @param string $authProvider
   */
  public function setAuthProvider($authProvider)
  {
    $this->authProvider = $authProvider;
  }
  /**
   * @return string
   */
  public function getAuthProvider()
  {
    return $this->authProvider;
  }
  /**
   * Required. CEL expression that returns a boolean. The only variable is
   * `identity`, which has the fields `principal`, `clientId`, `displayName`,
   * `provider`, `issuer`, `team`, `groups`, `scopes`, and `custom`. For
   * example: `"admins" in identity.groups` The expression can have a maximum of
   * 4,096 characters and a maximum nesting depth of 32.
   *
   * @param string $match
   */
  public function setMatch($match)
  {
    $this->match = $match;
  }
  /**
   * @return string
   */
  public function getMatch()
  {
    return $this->match;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudApigeeV1IdentityBinding::class, 'Google_Service_Apigee_GoogleCloudApigeeV1IdentityBinding');
