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

class GoogleCloudApigeeV1ClaimMappings extends \Google\Model
{
  /**
   * Optional. Claim holding the OAuth client ID, for example `cid`,
   * `client_id`, `azp` or `appid`. Populates `identity.clientId`.
   *
   * @var string
   */
  public $clientId;
  /**
   * Optional. Populates `identity.custom.` for each entry.
   *
   * @var string[]
   */
  public $custom;
  /**
   * Optional. Populates `identity.displayName`.
   *
   * @var string
   */
  public $displayName;
  /**
   * Optional. Populates `identity.groups`, normalized to a list of at most
   * 1,000 strings.
   *
   * @var string
   */
  public $groups;
  /**
   * Required. Claim holding the caller's stable ID, for example `sub` or `oid`.
   * Never email. Populates `identity.principal`.
   *
   * @var string
   */
  public $principal;
  /**
   * Optional. Populates `identity.scopes`. If unset, `scope` then `scp` is
   * used.
   *
   * @var string
   */
  public $scopes;
  /**
   * Optional. Populates `identity.team`, which AX records as `identity_team`.
   *
   * @var string
   */
  public $team;

  /**
   * Optional. Claim holding the OAuth client ID, for example `cid`,
   * `client_id`, `azp` or `appid`. Populates `identity.clientId`.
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
   * Optional. Populates `identity.custom.` for each entry.
   *
   * @param string[] $custom
   */
  public function setCustom($custom)
  {
    $this->custom = $custom;
  }
  /**
   * @return string[]
   */
  public function getCustom()
  {
    return $this->custom;
  }
  /**
   * Optional. Populates `identity.displayName`.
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
   * Optional. Populates `identity.groups`, normalized to a list of at most
   * 1,000 strings.
   *
   * @param string $groups
   */
  public function setGroups($groups)
  {
    $this->groups = $groups;
  }
  /**
   * @return string
   */
  public function getGroups()
  {
    return $this->groups;
  }
  /**
   * Required. Claim holding the caller's stable ID, for example `sub` or `oid`.
   * Never email. Populates `identity.principal`.
   *
   * @param string $principal
   */
  public function setPrincipal($principal)
  {
    $this->principal = $principal;
  }
  /**
   * @return string
   */
  public function getPrincipal()
  {
    return $this->principal;
  }
  /**
   * Optional. Populates `identity.scopes`. If unset, `scope` then `scp` is
   * used.
   *
   * @param string $scopes
   */
  public function setScopes($scopes)
  {
    $this->scopes = $scopes;
  }
  /**
   * @return string
   */
  public function getScopes()
  {
    return $this->scopes;
  }
  /**
   * Optional. Populates `identity.team`, which AX records as `identity_team`.
   *
   * @param string $team
   */
  public function setTeam($team)
  {
    $this->team = $team;
  }
  /**
   * @return string
   */
  public function getTeam()
  {
    return $this->team;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudApigeeV1ClaimMappings::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ClaimMappings');
