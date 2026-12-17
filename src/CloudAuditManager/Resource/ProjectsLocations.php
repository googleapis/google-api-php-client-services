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

namespace Google\Service\CloudAuditManager\Resource;

use Google\Service\CloudAuditManager\DownloadCertificationsRequest;
use Google\Service\CloudAuditManager\DownloadCertificationsResponse;
use Google\Service\CloudAuditManager\EnrollResourceRequest;
use Google\Service\CloudAuditManager\Enrollment;
use Google\Service\CloudAuditManager\ListLocationsResponse;
use Google\Service\CloudAuditManager\Location;

/**
 * The "locations" collection of methods.
 * Typical usage is:
 *  <code>
 *   $auditmanagerService = new Google\Service\CloudAuditManager(...);
 *   $locations = $auditmanagerService->projects_locations;
 *  </code>
 */
class ProjectsLocations extends \Google\Service\Resource
{
  /**
   * Download multiple compliance documents in a single zip file.
   * (locations.downloadCertifications)
   *
   * @param string $name Required. The name of the organization, folder, or
   * project that you want to download compliance documents for. Supported formats
   * include: `organizations/{organization}/locations/global`
   * `folders/{folder}/locations/global` `projects/{project}/locations/global`
   * @param DownloadCertificationsRequest $postBody
   * @param array $optParams Optional parameters.
   * @return DownloadCertificationsResponse
   * @throws \Google\Service\Exception
   */
  public function downloadCertifications($name, DownloadCertificationsRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('downloadCertifications', [$params], DownloadCertificationsResponse::class);
  }
  /**
   * Adds your project, folder, or organization to Audit Manager. This method
   * creates the Audit Manager service agent in your workload and grants required
   * permissions to the service agent. If you make this request on a workload
   * that's already enrolled, then this method overrides the existing set of
   * destinations. (locations.enrollResource)
   *
   * @param string $scope Required. Organization, folder, or project to enroll in
   * Audit Manager, in one of the following formats: *
   * `projects/{project}/locations/{location}` *
   * `folders/{folder}/locations/{location}` *
   * `organizations/{organization}/locations/{location}`
   * @param EnrollResourceRequest $postBody
   * @param array $optParams Optional parameters.
   * @return Enrollment
   * @throws \Google\Service\Exception
   */
  public function enrollResource($scope, EnrollResourceRequest $postBody, $optParams = [])
  {
    $params = ['scope' => $scope, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('enrollResource', [$params], Enrollment::class);
  }
  /**
   * Gets information about a location. (locations.get)
   *
   * @param string $name Resource name for the location.
   * @param array $optParams Optional parameters.
   * @return Location
   * @throws \Google\Service\Exception
   */
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Location::class);
  }
  /**
   * Lists information about the supported locations for this service. This method
   * lists locations based on the resource scope provided in the
   * ListLocationsRequest.name field: * **Global locations**: If `name` is empty,
   * the method lists the public locations available to all projects. * **Project-
   * specific locations**: If `name` follows the format `projects/{project}`, the
   * method lists locations visible to that specific project. This includes
   * public, private, or other project-specific locations enabled for the project.
   * For gRPC and client library implementations, the resource name is passed as
   * the `name` field. For direct service calls, the resource name is incorporated
   * into the request path based on the specific service implementation and
   * version. (locations.listProjectsLocations)
   *
   * @param string $name The resource that owns the locations collection, if
   * applicable.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string extraLocationTypes Optional. Do not use this field unless
   * explicitly documented otherwise. This is primarily for internal usage.
   * @opt_param string filter A filter to narrow down results to a preferred
   * subset. The filtering language accepts strings like `"displayName=tokyo"`,
   * and is documented in more detail in [AIP-160](https://google.aip.dev/160).
   * @opt_param int pageSize The maximum number of results to return. If not set,
   * the service selects a default.
   * @opt_param string pageToken A page token received from the `next_page_token`
   * field in the response. Send that page token to receive the subsequent page.
   * @return ListLocationsResponse
   * @throws \Google\Service\Exception
   */
  public function listProjectsLocations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLocationsResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ProjectsLocations::class, 'Google_Service_CloudAuditManager_Resource_ProjectsLocations');
