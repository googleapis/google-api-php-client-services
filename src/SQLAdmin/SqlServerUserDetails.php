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

namespace Google\Service\SQLAdmin;

class SqlServerUserDetails extends \Google\Collection
{
  protected $collection_key = 'serverRoles';
  /**
   * Indicates if the user has been disabled.
   *
   * @var bool
   */
  public $disabled;
  protected $passwordPolicyType = SqlServerUserPasswordPolicy::class;
  protected $passwordPolicyDataType = '';
  /**
   * Indicates the server roles for this user.
   *
   * @var string[]
   */
  public $serverRoles;

  /**
   * Indicates if the user has been disabled.
   *
   * @param bool $disabled
   */
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  /**
   * @return bool
   */
  public function getDisabled()
  {
    return $this->disabled;
  }
  /**
   * Optional. Lists the password policy boolean flags for this user. This
   * includes flags to enable or disable password policy and password expiration
   * rules configured on the Cloud SQL for SQL Server instance.
   *
   * @param SqlServerUserPasswordPolicy $passwordPolicy
   */
  public function setPasswordPolicy(SqlServerUserPasswordPolicy $passwordPolicy)
  {
    $this->passwordPolicy = $passwordPolicy;
  }
  /**
   * @return SqlServerUserPasswordPolicy
   */
  public function getPasswordPolicy()
  {
    return $this->passwordPolicy;
  }
  /**
   * Indicates the server roles for this user.
   *
   * @param string[] $serverRoles
   */
  public function setServerRoles($serverRoles)
  {
    $this->serverRoles = $serverRoles;
  }
  /**
   * @return string[]
   */
  public function getServerRoles()
  {
    return $this->serverRoles;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(SqlServerUserDetails::class, 'Google_Service_SQLAdmin_SqlServerUserDetails');
