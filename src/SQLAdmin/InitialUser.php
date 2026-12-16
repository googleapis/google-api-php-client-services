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

class InitialUser extends \Google\Collection
{
  /**
   * The database's built-in user type. Not supported for initial user creation.
   */
  public const TYPE_BUILT_IN = 'BUILT_IN';
  /**
   * Cloud IAM user. MySQL will truncate the @ and domain when it stores the
   * user.
   */
  public const TYPE_CLOUD_IAM_USER = 'CLOUD_IAM_USER';
  /**
   * Cloud IAM service account. For PostgreSQL, omit the .gserviceaccount.com
   * suffix. MySQL will truncate the @ and domain when it stores the user.
   */
  public const TYPE_CLOUD_IAM_SERVICE_ACCOUNT = 'CLOUD_IAM_SERVICE_ACCOUNT';
  /**
   * Cloud IAM group.
   */
  public const TYPE_CLOUD_IAM_GROUP = 'CLOUD_IAM_GROUP';
  /**
   * Login for a user that belongs to the Cloud IAM group. Not supported for
   * initial user creation.
   */
  public const TYPE_CLOUD_IAM_GROUP_USER = 'CLOUD_IAM_GROUP_USER';
  /**
   * Login for a service account that belongs to the Cloud IAM group. Not
   * supported for initial user creation.
   */
  public const TYPE_CLOUD_IAM_GROUP_SERVICE_ACCOUNT = 'CLOUD_IAM_GROUP_SERVICE_ACCOUNT';
  /**
   * Cloud IAM workforce identity.
   */
  public const TYPE_CLOUD_IAM_WORKFORCE_IDENTITY = 'CLOUD_IAM_WORKFORCE_IDENTITY';
  /**
   * Microsoft Entra ID user. Not supported for initial user creation.
   */
  public const TYPE_ENTRAID_USER = 'ENTRAID_USER';
  /**
   * Active Directory user. Not supported for initial user creation.
   */
  public const TYPE_ACTIVE_DIRECTORY_USER = 'ACTIVE_DIRECTORY_USER';
  protected $collection_key = 'roles';
  /**
   * Required. The name of the user in the Cloud SQL instance.
   *
   * @var string
   */
  public $name;
  /**
   * Optional. The database roles to be assigned to the user. If empty, will
   * grant role `cloudsqlsuperuser`.
   *
   * @var string[]
   */
  public $roles;
  /**
   * Required. The user type. Cannot be BUILT_IN.
   *
   * @var string
   */
  public $type;

  /**
   * Required. The name of the user in the Cloud SQL instance.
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
   * Optional. The database roles to be assigned to the user. If empty, will
   * grant role `cloudsqlsuperuser`.
   *
   * @param string[] $roles
   */
  public function setRoles($roles)
  {
    $this->roles = $roles;
  }
  /**
   * @return string[]
   */
  public function getRoles()
  {
    return $this->roles;
  }
  /**
   * Required. The user type. Cannot be BUILT_IN.
   *
   * Accepted values: BUILT_IN, CLOUD_IAM_USER, CLOUD_IAM_SERVICE_ACCOUNT,
   * CLOUD_IAM_GROUP, CLOUD_IAM_GROUP_USER, CLOUD_IAM_GROUP_SERVICE_ACCOUNT,
   * CLOUD_IAM_WORKFORCE_IDENTITY, ENTRAID_USER, ACTIVE_DIRECTORY_USER
   *
   * @param self::TYPE_* $type
   */
  public function setType($type)
  {
    $this->type = $type;
  }
  /**
   * @return self::TYPE_*
   */
  public function getType()
  {
    return $this->type;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(InitialUser::class, 'Google_Service_SQLAdmin_InitialUser');
