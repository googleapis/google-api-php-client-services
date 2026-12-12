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

namespace Google\Service\DLP;

class GooglePrivacyDlpV2AlloyDBProperties extends \Google\Model
{
  protected $alloydbIamType = GooglePrivacyDlpV2AlloyDBIamCredential::class;
  protected $alloydbIamDataType = '';
  /**
   * Optional. Immutable. The AlloyDB cluster for which the connection is
   * defined. Only one connection per cluster is allowed. This can only be set
   * at creation time, and cannot be updated. The primary instance of the
   * cluster will be connected to unless a preferred instance is specified. It
   * is an error to use a cluster_name from a different project or region than
   * the one that holds the connection. For example, a Connection resource for
   * AlloyDB cluster_name `projects/project-id/locations/us-
   * central1/clusters/cluster-id` must be created under the parent
   * `projects/project-id/locations/us-central1`
   *
   * @var string
   */
  public $clusterName;
  /**
   * Optional. The preferred instance to connect to. If not specified, the
   * primary instance of the cluster is used. For an instance "projects/project-
   * id/locations/us-central1/clusters/cluster-id/instances/instance-id", this
   * field is "instance-id".
   *
   * @var string
   */
  public $preferredInstance;
  protected $usernamePasswordType = GooglePrivacyDlpV2SecretManagerCredential::class;
  protected $usernamePasswordDataType = '';

  /**
   * Built-in IAM authentication (must be configured in AlloyDB).
   *
   * @param GooglePrivacyDlpV2AlloyDBIamCredential $alloydbIam
   */
  public function setAlloydbIam(GooglePrivacyDlpV2AlloyDBIamCredential $alloydbIam)
  {
    $this->alloydbIam = $alloydbIam;
  }
  /**
   * @return GooglePrivacyDlpV2AlloyDBIamCredential
   */
  public function getAlloydbIam()
  {
    return $this->alloydbIam;
  }
  /**
   * Optional. Immutable. The AlloyDB cluster for which the connection is
   * defined. Only one connection per cluster is allowed. This can only be set
   * at creation time, and cannot be updated. The primary instance of the
   * cluster will be connected to unless a preferred instance is specified. It
   * is an error to use a cluster_name from a different project or region than
   * the one that holds the connection. For example, a Connection resource for
   * AlloyDB cluster_name `projects/project-id/locations/us-
   * central1/clusters/cluster-id` must be created under the parent
   * `projects/project-id/locations/us-central1`
   *
   * @param string $clusterName
   */
  public function setClusterName($clusterName)
  {
    $this->clusterName = $clusterName;
  }
  /**
   * @return string
   */
  public function getClusterName()
  {
    return $this->clusterName;
  }
  /**
   * Optional. The preferred instance to connect to. If not specified, the
   * primary instance of the cluster is used. For an instance "projects/project-
   * id/locations/us-central1/clusters/cluster-id/instances/instance-id", this
   * field is "instance-id".
   *
   * @param string $preferredInstance
   */
  public function setPreferredInstance($preferredInstance)
  {
    $this->preferredInstance = $preferredInstance;
  }
  /**
   * @return string
   */
  public function getPreferredInstance()
  {
    return $this->preferredInstance;
  }
  /**
   * A username and password stored in Secret Manager.
   *
   * @param GooglePrivacyDlpV2SecretManagerCredential $usernamePassword
   */
  public function setUsernamePassword(GooglePrivacyDlpV2SecretManagerCredential $usernamePassword)
  {
    $this->usernamePassword = $usernamePassword;
  }
  /**
   * @return GooglePrivacyDlpV2SecretManagerCredential
   */
  public function getUsernamePassword()
  {
    return $this->usernamePassword;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GooglePrivacyDlpV2AlloyDBProperties::class, 'Google_Service_DLP_GooglePrivacyDlpV2AlloyDBProperties');
