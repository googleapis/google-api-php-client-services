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

class UserWorkloadsServiceAccount extends \Google\Model
{
  /**
   * Required. The email address of the Google Service Account that will be used
   * by the Kubernetes Service Account.
   *
   * @var string
   */
  public $googleServiceAccount;
  /**
   * Required. The name of the Kubernetes Service Account to be created in the
   * Kubernetes cluster.
   *
   * @var string
   */
  public $kubernetesServiceAccount;

  /**
   * Required. The email address of the Google Service Account that will be used
   * by the Kubernetes Service Account.
   *
   * @param string $googleServiceAccount
   */
  public function setGoogleServiceAccount($googleServiceAccount)
  {
    $this->googleServiceAccount = $googleServiceAccount;
  }
  /**
   * @return string
   */
  public function getGoogleServiceAccount()
  {
    return $this->googleServiceAccount;
  }
  /**
   * Required. The name of the Kubernetes Service Account to be created in the
   * Kubernetes cluster.
   *
   * @param string $kubernetesServiceAccount
   */
  public function setKubernetesServiceAccount($kubernetesServiceAccount)
  {
    $this->kubernetesServiceAccount = $kubernetesServiceAccount;
  }
  /**
   * @return string
   */
  public function getKubernetesServiceAccount()
  {
    return $this->kubernetesServiceAccount;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(UserWorkloadsServiceAccount::class, 'Google_Service_CloudComposer_UserWorkloadsServiceAccount');
