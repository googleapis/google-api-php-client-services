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

namespace Google\Service\NetworkServices\Resource;

use Google\Service\NetworkServices\ListTelemetryPoliciesResponse;
use Google\Service\NetworkServices\Operation;
use Google\Service\NetworkServices\TelemetryPolicy;

/**
 * The "telemetryPolicies" collection of methods.
 * Typical usage is:
 *  <code>
 *   $networkservicesService = new Google\Service\NetworkServices(...);
 *   $telemetryPolicies = $networkservicesService->projects_locations_telemetryPolicies;
 *  </code>
 */
class ProjectsLocationsTelemetryPolicies extends \Google\Service\Resource
{
  /**
   * Creates a new TelemetryPolicy in a given project and location.
   * (telemetryPolicies.create)
   *
   * @param string $parent Required. The parent resource where this policy will be
   * created. Must be in the format `projects/{project}/locations/{location}`.
   * @param TelemetryPolicy $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string telemetryPolicyId Required. The ID to use for the telemetry
   * policy, which will become the final component of the telemetry policy's
   * resource name. This value must be 4-63 characters long, and match the regular
   * expression `[a-z]([-a-z0-9]{2,61}[a-z0-9])`.
   * @return Operation
   * @throws \Google\Service\Exception
   */
  public function create($parent, TelemetryPolicy $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  /**
   * Deletes a single TelemetryPolicy. (telemetryPolicies.delete)
   *
   * @param string $name Required. A name of the TelemetryPolicy to delete. Must
   * be in the format `projects/{project}/locations/{location}/telemetryPolicies/{
   * telemetry_policy}`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string etag Optional. The etag of the TelemetryPolicy. If this is
   * provided, it must match the server's etag.
   * @return Operation
   * @throws \Google\Service\Exception
   */
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  /**
   * Gets details of a single TelemetryPolicy. (telemetryPolicies.get)
   *
   * @param string $name Required. A name of the TelemetryPolicy to get. Must be
   * in the format `projects/{project}/locations/{location}/telemetryPolicies/{tel
   * emetry_policy}`.
   * @param array $optParams Optional parameters.
   * @return TelemetryPolicy
   * @throws \Google\Service\Exception
   */
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TelemetryPolicy::class);
  }
  /**
   * Lists TelemetryPolicies in a given project and location.
   * (telemetryPolicies.listProjectsLocationsTelemetryPolicies)
   *
   * @param string $parent Required. The project and location from which the
   * TelemetryPolicies should be listed, specified in the format
   * `projects/{project}/locations/{location}`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param int pageSize Optional. The maximum number of policies to return.
   * The service may return fewer than this value. If unspecified, at most 50
   * policies will be returned. The maximum value is 1000; values above 1000 will
   * be coerced to 1000.
   * @opt_param string pageToken Optional. A page token, received from a previous
   * `ListTelemetryPolicies` call. Provide this to retrieve the subsequent page.
   * @return ListTelemetryPoliciesResponse
   * @throws \Google\Service\Exception
   */
  public function listProjectsLocationsTelemetryPolicies($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTelemetryPoliciesResponse::class);
  }
  /**
   * Updates the parameters of a single TelemetryPolicy. (telemetryPolicies.patch)
   *
   * @param string $name Identifier. Represents the resource name of the policy.
   * Format: `projects/{project}/locations/{location}/telemetryPolicies/{telemetry
   * _policy}`
   * @param TelemetryPolicy $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param bool allowMissing Optional. If set to true, and the telemetry
   * policy is not found, a new telemetry policy will be created. In this
   * situation, `update_mask` is ignored.
   * @opt_param string updateMask Optional. Field mask is used to specify the
   * fields to be overwritten in the TelemetryPolicy resource by the update. The
   * fields specified in the update_mask are relative to the resource, not the
   * full request. A field will be overwritten if it is in the mask. If the
   * `update_mask` is not provided, the service will treat it as an implied field
   * mask equivalent to all fields provided in the request message. This means
   * that only the fields populated in the `telemetry_policy` field will be
   * updated. The special value `*` can be used to indicate full replacement.
   * @return Operation
   * @throws \Google\Service\Exception
   */
  public function patch($name, TelemetryPolicy $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ProjectsLocationsTelemetryPolicies::class, 'Google_Service_NetworkServices_Resource_ProjectsLocationsTelemetryPolicies');
