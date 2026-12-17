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

namespace Google\Service\CloudKMS\Resource;

use Google\Service\CloudKMS\AutokeyConfig;
use Google\Service\CloudKMS\KeyAccessJustificationsPolicyConfig;
use Google\Service\CloudKMS\ShowEffectiveAutokeyConfigResponse;
use Google\Service\CloudKMS\ShowEffectiveKeyAccessJustificationsEnrollmentConfigResponse;
use Google\Service\CloudKMS\ShowEffectiveKeyAccessJustificationsPolicyConfigResponse;

/**
 * The "projects" collection of methods.
 * Typical usage is:
 *  <code>
 *   $cloudkmsService = new Google\Service\CloudKMS(...);
 *   $projects = $cloudkmsService->projects;
 *  </code>
 */
class Projects extends \Google\Service\Resource
{
  /**
   * Returns the AutokeyConfig for a folder or project.
   * (projects.getAutokeyConfig)
   *
   * @param string $name Required. Name of the AutokeyConfig resource, e.g.
   * `folders/{FOLDER_NUMBER}/autokeyConfig`,
   * `projects/{PROJECT_NUMBER}/autokeyConfig`, or
   * `projects/{PROJECT_ID}/autokeyConfig`.
   * @param array $optParams Optional parameters.
   * @return AutokeyConfig
   * @throws \Google\Service\Exception
   */
  public function getAutokeyConfig($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getAutokeyConfig', [$params], AutokeyConfig::class);
  }
  /**
   * Gets the KeyAccessJustificationsPolicyConfig for a given organization,
   * folder, or project. # IAM Permissions Authorization requires the following
   * IAM permission on the specified resource `name`: -
   * `cloudkms.kajPolicyConfigs.get` (projects.getKajPolicyConfig)
   *
   * @param string $name Required. Specifies the name of the
   * KeyAccessJustificationsPolicyConfig to get.
   * @param array $optParams Optional parameters.
   * @return KeyAccessJustificationsPolicyConfig
   * @throws \Google\Service\Exception
   */
  public function getKajPolicyConfig($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getKajPolicyConfig', [$params], KeyAccessJustificationsPolicyConfig::class);
  }
  /**
   * Returns the effective Cloud KMS Autokey configuration for a given project or
   * folder. Note on permissions: - If called on a project (`projects/{project}`),
   * requires `cloudkms.projects.showEffectiveAutokeyConfig`. - If called on a
   * folder (`folders/{folder}`), requires
   * `cloudkms.folders.showEffectiveAutokeyConfig`.
   * (projects.showEffectiveAutokeyConfig)
   *
   * @param string $parent Required. Name of the resource project or folder to
   * show the effective Cloud KMS Autokey configuration for. This may be helpful
   * for evaluating the effect of nested folder configurations on a given resource
   * project. Format: * projects/{project} * folders/{folder}
   * @param array $optParams Optional parameters.
   * @return ShowEffectiveAutokeyConfigResponse
   * @throws \Google\Service\Exception
   */
  public function showEffectiveAutokeyConfig($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('showEffectiveAutokeyConfig', [$params], ShowEffectiveAutokeyConfigResponse::class);
  }
  /**
   * Returns the KeyAccessJustificationsEnrollmentConfig of the resource closest
   * to the given project in hierarchy. # IAM Permissions Authorization requires
   * the following IAM permission on the specified resource `project`: -
   * `cloudkms.projects.showEffectiveKajEnrollmentConfig`
   * (projects.showEffectiveKeyAccessJustificationsEnrollmentConfig)
   *
   * @param string $project Required. Specifies the number or id of the project to
   * get the effective KeyAccessJustificationsEnrollmentConfig for.
   * @param array $optParams Optional parameters.
   * @return ShowEffectiveKeyAccessJustificationsEnrollmentConfigResponse
   * @throws \Google\Service\Exception
   */
  public function showEffectiveKeyAccessJustificationsEnrollmentConfig($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('showEffectiveKeyAccessJustificationsEnrollmentConfig', [$params], ShowEffectiveKeyAccessJustificationsEnrollmentConfigResponse::class);
  }
  /**
   * Returns the KeyAccessJustificationsPolicyConfig of the resource closest to
   * the given project in hierarchy. # IAM Permissions Authorization requires the
   * following IAM permission on the specified resource `project`: -
   * `cloudkms.projects.showEffectiveKajPolicyConfig`
   * (projects.showEffectiveKeyAccessJustificationsPolicyConfig)
   *
   * @param string $project Required. Specifies the number or id of the project to
   * get the effective KeyAccessJustificationsPolicyConfig. In the format of
   * "projects/{|}"
   * @param array $optParams Optional parameters.
   * @return ShowEffectiveKeyAccessJustificationsPolicyConfigResponse
   * @throws \Google\Service\Exception
   */
  public function showEffectiveKeyAccessJustificationsPolicyConfig($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('showEffectiveKeyAccessJustificationsPolicyConfig', [$params], ShowEffectiveKeyAccessJustificationsPolicyConfigResponse::class);
  }
  /**
   * Updates the AutokeyConfig for a folder or a project. The caller must have
   * both `cloudkms.autokeyConfigs.update` permission on the parent folder and
   * `cloudkms.cryptoKeys.setIamPolicy` permission on the provided key project. A
   * KeyHandle creation in the folder's descendant projects will use this
   * configuration to determine where to create the resulting CryptoKey.
   * (projects.updateAutokeyConfig)
   *
   * @param string $name Identifier. Name of the AutokeyConfig resource, e.g.
   * `folders/{FOLDER_NUMBER}/autokeyConfig`,
   * `projects/{PROJECT_NUMBER}/autokeyConfig`, or
   * `projects/{PROJECT_ID}/autokeyConfig`.
   * @param AutokeyConfig $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string updateMask Required. Masks which fields of the
   * AutokeyConfig to update, e.g. `keyProject`.
   * @return AutokeyConfig
   * @throws \Google\Service\Exception
   */
  public function updateAutokeyConfig($name, AutokeyConfig $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateAutokeyConfig', [$params], AutokeyConfig::class);
  }
  /**
   * Updates the KeyAccessJustificationsPolicyConfig for a given organization,
   * folder, or project. # IAM Permissions Authorization requires the following
   * IAM permission on the specified resource
   * `key_access_justifications_policy_config.name`: -
   * `cloudkms.kajPolicyConfigs.update` (projects.updateKajPolicyConfig)
   *
   * @param string $name Identifier. Represents the resource name for this
   * KeyAccessJustificationsPolicyConfig in the format of
   * "{organizations|folders|projects}/kajPolicyConfig".
   * @param KeyAccessJustificationsPolicyConfig $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string updateMask Optional. Specifies the list of fields to
   * update.
   * @return KeyAccessJustificationsPolicyConfig
   * @throws \Google\Service\Exception
   */
  public function updateKajPolicyConfig($name, KeyAccessJustificationsPolicyConfig $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateKajPolicyConfig', [$params], KeyAccessJustificationsPolicyConfig::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Projects::class, 'Google_Service_CloudKMS_Resource_Projects');
