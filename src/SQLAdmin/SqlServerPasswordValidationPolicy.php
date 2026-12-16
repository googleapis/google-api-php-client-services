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

class SqlServerPasswordValidationPolicy extends \Google\Model
{
  /**
   * Optional. Enables password policy enforcement for SQL Server logins created
   * via Cloud SQL APIs. When set to `true`, Cloud SQL enforces default password
   * policy rules when creating or altering logins via the Control Plane: -
   * Minimum length of 8 characters (can be overridden by
   * `password_minimum_length`). - Character complexity (password must contain
   * characters from at least 3 of 4 categories: uppercase, lowercase, numbers,
   * and special characters). - Password must not contain the SQL Server login
   * name. Setting this flag to `true` also allows configuring custom password
   * policy rules on the instance (such as history length, minimum age, and
   * maximum age). Note: Password policies are already enforced by default for
   * logins created directly within SQL Server T-SQL. Setting this flag to
   * `true` will also enable password policy enforcement for logins created via
   * Cloud SQL APIs.
   *
   * @var bool
   */
  public $enablePasswordPolicy;
  /**
   * Optional. Specifies the number of previously used passwords that cannot be
   * reused when creating or updating a password for a local login. Allowed
   * values range from 1 to 24. If set to `null`, password history validation is
   * disabled for the instance. Requires `enable_password_policy` to be `true`.
   *
   * @var int
   */
  public $passwordHistoryLength;
  /**
   * Optional. Specifies the maximum duration that a password remains valid
   * before it expires for a local login. Allowed values range from 1 to 999
   * days (must be a whole number of days; sub-day values are not supported). If
   * set to `null`, password expiration validation is disabled for the instance.
   * Requires `enable_password_policy` to be `true`.
   *
   * @var string
   */
  public $passwordMaximumAge;
  /**
   * Optional. Specifies the minimum duration that must pass before a password
   * can be changed for a local login. Allowed values range from 1 to 999 days
   * (must be a whole number of days; sub-day values are not supported). If set
   * to `null`, minimum age validation is disabled for the instance. Requires
   * `enable_password_policy` to be `true`.
   *
   * @var string
   */
  public $passwordMinimumAge;
  /**
   * Optional. Specifies the minimum number of characters required for passwords
   * on local logins. Allowed values range from 8 to 14 for SQL Server 2022, and
   * 8 to 128 for SQL Server 2025. If unspecified, defaults to 8. Requires
   * `enable_password_policy` to be `true`.
   *
   * @var int
   */
  public $passwordMinimumLength;

  /**
   * Optional. Enables password policy enforcement for SQL Server logins created
   * via Cloud SQL APIs. When set to `true`, Cloud SQL enforces default password
   * policy rules when creating or altering logins via the Control Plane: -
   * Minimum length of 8 characters (can be overridden by
   * `password_minimum_length`). - Character complexity (password must contain
   * characters from at least 3 of 4 categories: uppercase, lowercase, numbers,
   * and special characters). - Password must not contain the SQL Server login
   * name. Setting this flag to `true` also allows configuring custom password
   * policy rules on the instance (such as history length, minimum age, and
   * maximum age). Note: Password policies are already enforced by default for
   * logins created directly within SQL Server T-SQL. Setting this flag to
   * `true` will also enable password policy enforcement for logins created via
   * Cloud SQL APIs.
   *
   * @param bool $enablePasswordPolicy
   */
  public function setEnablePasswordPolicy($enablePasswordPolicy)
  {
    $this->enablePasswordPolicy = $enablePasswordPolicy;
  }
  /**
   * @return bool
   */
  public function getEnablePasswordPolicy()
  {
    return $this->enablePasswordPolicy;
  }
  /**
   * Optional. Specifies the number of previously used passwords that cannot be
   * reused when creating or updating a password for a local login. Allowed
   * values range from 1 to 24. If set to `null`, password history validation is
   * disabled for the instance. Requires `enable_password_policy` to be `true`.
   *
   * @param int $passwordHistoryLength
   */
  public function setPasswordHistoryLength($passwordHistoryLength)
  {
    $this->passwordHistoryLength = $passwordHistoryLength;
  }
  /**
   * @return int
   */
  public function getPasswordHistoryLength()
  {
    return $this->passwordHistoryLength;
  }
  /**
   * Optional. Specifies the maximum duration that a password remains valid
   * before it expires for a local login. Allowed values range from 1 to 999
   * days (must be a whole number of days; sub-day values are not supported). If
   * set to `null`, password expiration validation is disabled for the instance.
   * Requires `enable_password_policy` to be `true`.
   *
   * @param string $passwordMaximumAge
   */
  public function setPasswordMaximumAge($passwordMaximumAge)
  {
    $this->passwordMaximumAge = $passwordMaximumAge;
  }
  /**
   * @return string
   */
  public function getPasswordMaximumAge()
  {
    return $this->passwordMaximumAge;
  }
  /**
   * Optional. Specifies the minimum duration that must pass before a password
   * can be changed for a local login. Allowed values range from 1 to 999 days
   * (must be a whole number of days; sub-day values are not supported). If set
   * to `null`, minimum age validation is disabled for the instance. Requires
   * `enable_password_policy` to be `true`.
   *
   * @param string $passwordMinimumAge
   */
  public function setPasswordMinimumAge($passwordMinimumAge)
  {
    $this->passwordMinimumAge = $passwordMinimumAge;
  }
  /**
   * @return string
   */
  public function getPasswordMinimumAge()
  {
    return $this->passwordMinimumAge;
  }
  /**
   * Optional. Specifies the minimum number of characters required for passwords
   * on local logins. Allowed values range from 8 to 14 for SQL Server 2022, and
   * 8 to 128 for SQL Server 2025. If unspecified, defaults to 8. Requires
   * `enable_password_policy` to be `true`.
   *
   * @param int $passwordMinimumLength
   */
  public function setPasswordMinimumLength($passwordMinimumLength)
  {
    $this->passwordMinimumLength = $passwordMinimumLength;
  }
  /**
   * @return int
   */
  public function getPasswordMinimumLength()
  {
    return $this->passwordMinimumLength;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(SqlServerPasswordValidationPolicy::class, 'Google_Service_SQLAdmin_SqlServerPasswordValidationPolicy');
