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

class UserWorkloadsConfig extends \Google\Collection
{
  protected $collection_key = 'serviceAccounts';
  protected $serviceAccountsType = UserWorkloadsServiceAccount::class;
  protected $serviceAccountsDataType = 'array';

  /**
   * Optional. A list of service accounts used by user workloads. Currently,
   * only KubernetesPodOperator workloads support usage of custom service
   * accounts different from the environment service account. There is a limit
   * of 100 user workloads service accounts per Composer environment. Only used
   * in Composer 3.
   *
   * @param UserWorkloadsServiceAccount[] $serviceAccounts
   */
  public function setServiceAccounts($serviceAccounts)
  {
    $this->serviceAccounts = $serviceAccounts;
  }
  /**
   * @return UserWorkloadsServiceAccount[]
   */
  public function getServiceAccounts()
  {
    return $this->serviceAccounts;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(UserWorkloadsConfig::class, 'Google_Service_CloudComposer_UserWorkloadsConfig');
