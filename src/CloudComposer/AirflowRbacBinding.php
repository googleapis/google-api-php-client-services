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

namespace Google\Service\CloudComposer;

class AirflowRbacBinding extends \Google\Collection
{
  protected $collection_key = 'members';
  /**
   * Required. Specifies the identities to which the role is granted. Each
   * identity has one of the following forms: * `user:{email}`: the email
   * address of a user account. For example, `user:alice@example.com`. *
   * `group:{email}`: the email address of a group. For example,
   * `group:admins@example.com`. * `serviceAccount:{email}`: the email address
   * of a service account. For example, `serviceAccount:my-sa@my-
   * project.iam.gserviceaccount.com`. * `principal://iam.googleapis.com/locatio
   * ns/global/workforcePools/{pool_id}/subject/{subject_attribute_value}`: a
   * single identity in a workforce identity pool. Each `user:`, `group:`, or
   * `serviceAccount:` identity must exist when it is added, and its prefix must
   * match its type. All bindings together can list at most 1000 members,
   * counting repetitions, and at most 50 distinct groups.
   *
   * @var string[]
   */
  public $members;
  /**
   * Required. Specifies the name of the Airflow role.
   *
   * @var string
   */
  public $role;

  /**
   * Required. Specifies the identities to which the role is granted. Each
   * identity has one of the following forms: * `user:{email}`: the email
   * address of a user account. For example, `user:alice@example.com`. *
   * `group:{email}`: the email address of a group. For example,
   * `group:admins@example.com`. * `serviceAccount:{email}`: the email address
   * of a service account. For example, `serviceAccount:my-sa@my-
   * project.iam.gserviceaccount.com`. * `principal://iam.googleapis.com/locatio
   * ns/global/workforcePools/{pool_id}/subject/{subject_attribute_value}`: a
   * single identity in a workforce identity pool. Each `user:`, `group:`, or
   * `serviceAccount:` identity must exist when it is added, and its prefix must
   * match its type. All bindings together can list at most 1000 members,
   * counting repetitions, and at most 50 distinct groups.
   *
   * @param string[] $members
   */
  public function setMembers($members)
  {
    $this->members = $members;
  }
  /**
   * @return string[]
   */
  public function getMembers()
  {
    return $this->members;
  }
  /**
   * Required. Specifies the name of the Airflow role.
   *
   * @param string $role
   */
  public function setRole($role)
  {
    $this->role = $role;
  }
  /**
   * @return string
   */
  public function getRole()
  {
    return $this->role;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(AirflowRbacBinding::class, 'Google_Service_CloudComposer_AirflowRbacBinding');
