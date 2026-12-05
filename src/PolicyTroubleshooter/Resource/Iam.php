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

namespace Google\Service\PolicyTroubleshooter\Resource;

use Google\Service\PolicyTroubleshooter\GoogleCloudPolicytroubleshooterIamV3TroubleshootIamPolicyRequest;
use Google\Service\PolicyTroubleshooter\GoogleCloudPolicytroubleshooterIamV3TroubleshootIamPolicyResponse;

/**
 * The "iam" collection of methods.
 * Typical usage is:
 *  <code>
 *   $policytroubleshooterService = new Google\Service\PolicyTroubleshooter(...);
 *   $iam = $policytroubleshooterService->iam;
 *  </code>
 */
class Iam extends \Google\Service\Resource
{
  /**
   * Checks whether a principal has a specific permission for a specific resource,
   * and explains why the principal does or doesn't have that permission. # IAM
   * Permissions Policy Troubleshooter analyzes a principal's access based on the
   * policies that the caller has permission to view: - **Allow policies:**
   * Requires `..getIamPolicy` on the target resource specified in
   * `access_tuple.full_resource_name` and on its ancestor resources (for example,
   * `resourcemanager.projects.getIamPolicy` or
   * `resourcemanager.organizations.getIamPolicy`). These permissions are included
   * in the Security Reviewer role (`roles/iam.securityReviewer`). If the role
   * binding contains certain elements (such as custom roles, conditions, service
   * account principal sets, or Google Groups), additional read permissions may be
   * required. - **Deny policies:** Requires `iam.denypolicies.get` and
   * `iam.denypolicies.list` on the target resource and its ancestor resources.
   * These permissions are included in the Deny Reviewer role
   * (`roles/iam.denyReviewer`). - **Principal access boundary (PAB) policies:**
   * Requires `iam.principalaccessboundarypolicies.get` on the organization whose
   * principal set includes the principal. This permission is included in the
   * Principal Access Boundary Policy Viewer role
   * (`roles/iam.principalAccessBoundaryViewer`). Also requires organization-level
   * permissions to view policy bindings for relevant principal sets. These
   * permissions have the form `..searchPolicyBindings`, where `` is the principal
   * set and `` is the service that owns the principal set (for example,
   * `resourcemanager.projects.searchPolicyBindings` or
   * `iam.workforcePools.searchPolicyBindings`). For more information, see
   * [Required permissions for Policy
   * Troubleshooter](https://cloud.google.com/policy-
   * intelligence/docs/troubleshoot-access#required-permissions).
   * (iam.troubleshoot)
   *
   * @param GoogleCloudPolicytroubleshooterIamV3TroubleshootIamPolicyRequest $postBody
   * @param array $optParams Optional parameters.
   * @return GoogleCloudPolicytroubleshooterIamV3TroubleshootIamPolicyResponse
   * @throws \Google\Service\Exception
   */
  public function troubleshoot(GoogleCloudPolicytroubleshooterIamV3TroubleshootIamPolicyRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('troubleshoot', [$params], GoogleCloudPolicytroubleshooterIamV3TroubleshootIamPolicyResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Iam::class, 'Google_Service_PolicyTroubleshooter_Resource_Iam');
