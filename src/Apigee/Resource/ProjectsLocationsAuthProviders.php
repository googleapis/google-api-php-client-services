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

namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1AuthProvider;
use Google\Service\Apigee\GoogleCloudApigeeV1ComputeAuthProvidersResponse;
use Google\Service\Apigee\GoogleCloudApigeeV1ListAuthProvidersResponse;
use Google\Service\Apigee\GoogleProtobufEmpty;

/**
 * The "authProviders" collection of methods.
 * Typical usage is:
 *  <code>
 *   $apigeeService = new Google\Service\Apigee(...);
 *   $authProviders = $apigeeService->projects_locations_authProviders;
 *  </code>
 */
class ProjectsLocationsAuthProviders extends \Google\Service\Resource
{
  /**
   * Computes and returns a single data structure representing all AuthProviders
   * in a project and location. Runtime PDPs poll this method. The result can lag
   * recent writes by a few seconds; `read_time` in the response says how current
   * it is. (authProviders.compute)
   *
   * @param string $parent Required. Format:
   * `projects/{project}/locations/{location}`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string etag Optional. The `etag` from the caller's previous
   * response. If it still matches, the server returns `unchanged = true` and no
   * AuthProviders, so polls with nothing new stay cheap.
   * @return GoogleCloudApigeeV1ComputeAuthProvidersResponse
   * @throws \Google\Service\Exception
   */
  public function compute($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('compute', [$params], GoogleCloudApigeeV1ComputeAuthProvidersResponse::class);
  }
  /**
   * Creates an AuthProvider. (authProviders.create)
   *
   * @param string $parent Required. The project and location to create the
   * AuthProvider in. Format: `projects/{project}/locations/{location}`.
   * @param GoogleCloudApigeeV1AuthProvider $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string authProviderId Required. The ID to use for the
   * AuthProvider, which becomes the final component of its resource name. Must be
   * 1-63 characters, start with a lowercase letter, end with a lowercase letter
   * or digit, and contain only lowercase letters, digits and hyphens.
   * @return GoogleCloudApigeeV1AuthProvider
   * @throws \Google\Service\Exception
   */
  public function create($parent, GoogleCloudApigeeV1AuthProvider $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudApigeeV1AuthProvider::class);
  }
  /**
   * Deletes an AuthProvider. (authProviders.delete)
   *
   * @param string $name Required. Format:
   * `projects/{project}/locations/{location}/authProviders/{auth_provider}`.
   * @param array $optParams Optional parameters.
   * @return GoogleProtobufEmpty
   * @throws \Google\Service\Exception
   */
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleProtobufEmpty::class);
  }
  /**
   * Gets an AuthProvider. (authProviders.get)
   *
   * @param string $name Required. Format:
   * `projects/{project}/locations/{location}/authProviders/{auth_provider}`.
   * @param array $optParams Optional parameters.
   * @return GoogleCloudApigeeV1AuthProvider
   * @throws \Google\Service\Exception
   */
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudApigeeV1AuthProvider::class);
  }
  /**
   * Lists AuthProviders in a project and location.
   * (authProviders.listProjectsLocationsAuthProviders)
   *
   * @param string $parent Required. Format:
   * `projects/{project}/locations/{location}`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param int pageSize Optional. Maximum number of AuthProviders to return.
   * Defaults to 50; values above 1000 are coerced to 1000.
   * @opt_param string pageToken Optional. Page token from a previous
   * `ListAuthProviders` call.
   * @return GoogleCloudApigeeV1ListAuthProvidersResponse
   * @throws \Google\Service\Exception
   */
  public function listProjectsLocationsAuthProviders($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApigeeV1ListAuthProvidersResponse::class);
  }
  /**
   * Updates an AuthProvider. (authProviders.patch)
   *
   * @param string $name Identifier. Format:
   * `projects/{project}/locations/{location}/authProviders/{auth_provider}`.
   * @param GoogleCloudApigeeV1AuthProvider $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string updateMask Optional. Fields to update. If unset, all
   * populated mutable fields are updated. `*` replaces all mutable fields.
   * @return GoogleCloudApigeeV1AuthProvider
   * @throws \Google\Service\Exception
   */
  public function patch($name, GoogleCloudApigeeV1AuthProvider $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudApigeeV1AuthProvider::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ProjectsLocationsAuthProviders::class, 'Google_Service_Apigee_Resource_ProjectsLocationsAuthProviders');
