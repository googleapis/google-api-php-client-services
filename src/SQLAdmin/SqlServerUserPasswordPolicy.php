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

class SqlServerUserPasswordPolicy extends \Google\Model
{
  /**
   * Optional. Indicates whether the SQL Server `CHECK_EXPIRATION` policy is
   * enforced for this login. If set to `true`, the login follows the password
   * expiration rules configured on the instance, and the password periodically
   * expires, requiring the user to change it to maintain access. If set to
   * `false`, expiration rules are ignored for this login.
   *
   * @var bool
   */
  public $checkExpiry;
  /**
   * Optional. Indicates whether the SQL Server `CHECK_POLICY` policy is
   * enforced for this login. If set to `true`, the login follows the custom
   * password policy configured on the instance (or the default policy if no
   * custom policy is configured). If set to `false`, password policy rules are
   * ignored for this login.
   *
   * @var bool
   */
  public $checkPolicy;

  /**
   * Optional. Indicates whether the SQL Server `CHECK_EXPIRATION` policy is
   * enforced for this login. If set to `true`, the login follows the password
   * expiration rules configured on the instance, and the password periodically
   * expires, requiring the user to change it to maintain access. If set to
   * `false`, expiration rules are ignored for this login.
   *
   * @param bool $checkExpiry
   */
  public function setCheckExpiry($checkExpiry)
  {
    $this->checkExpiry = $checkExpiry;
  }
  /**
   * @return bool
   */
  public function getCheckExpiry()
  {
    return $this->checkExpiry;
  }
  /**
   * Optional. Indicates whether the SQL Server `CHECK_POLICY` policy is
   * enforced for this login. If set to `true`, the login follows the custom
   * password policy configured on the instance (or the default policy if no
   * custom policy is configured). If set to `false`, password policy rules are
   * ignored for this login.
   *
   * @param bool $checkPolicy
   */
  public function setCheckPolicy($checkPolicy)
  {
    $this->checkPolicy = $checkPolicy;
  }
  /**
   * @return bool
   */
  public function getCheckPolicy()
  {
    return $this->checkPolicy;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(SqlServerUserPasswordPolicy::class, 'Google_Service_SQLAdmin_SqlServerUserPasswordPolicy');
