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

use Google\Service\NetworkServices\CdnEdgeExtension;
use Google\Service\NetworkServices\ListCdnEdgeExtensionsResponse;
use Google\Service\NetworkServices\Operation;

/**
 * The "cdnEdgeExtensions" collection of methods.
 * Typical usage is:
 *  <code>
 *   $networkservicesService = new Google\Service\NetworkServices(...);
 *   $cdnEdgeExtensions = $networkservicesService->projects_locations_cdnEdgeExtensions;
 *  </code>
 */
class ProjectsLocationsCdnEdgeExtensions extends \Google\Service\Resource
{
  /**
   * Creates a new `CdnEdgeExtension` resource in a given project and location.
   * (cdnEdgeExtensions.create)
   *
   * @param string $parent Required. The parent resource of the `CdnEdgeExtension`
   * resource. Must be in the format `projects/{project}/locations/{location}`.
   * @param CdnEdgeExtension $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string cdnEdgeExtensionId Required. User-provided ID of the
   * `CdnEdgeExtension` resource to be created.
   * @opt_param string requestId Optional. An ID to identify requests. Specify a
   * unique request ID so that if you must retry your request, the server can
   * ignore the request if it has already been completed. The server guarantees
   * this behavior for at least 60 minutes after the first request. For example,
   * consider a situation where you make an initial request and the request times
   * out. If you make the request again with the same request ID, the server
   * ignores the second request. This prevents clients from accidentally creating
   * duplicate commitments. The request ID must be a valid UUID with the exception
   * that the zero UUID isn't supported (`00000000-0000-0000-0000-000000000000`).
   * @return Operation
   * @throws \Google\Service\Exception
   */
  public function create($parent, CdnEdgeExtension $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  /**
   * Deletes the specified `CdnEdgeExtension` resource. (cdnEdgeExtensions.delete)
   *
   * @param string $name Required. The name of the `CdnEdgeExtension` resource to
   * delete. Must be in the format `projects/{project}/locations/{location}/cdnEdg
   * eExtensions/{cdn_edge_extension}`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string requestId Optional. An ID to identify requests. Specify a
   * unique request ID so that if you must retry your request, the server can
   * ignore the request if it has already been completed. The server guarantees
   * this behavior for at least 60 minutes after the first request. For example,
   * consider a situation where you make an initial request and the request times
   * out. If you make the request again with the same request ID, the server
   * ignores the second request. This prevents clients from accidentally creating
   * duplicate commitments. The request ID must be a valid UUID with the exception
   * that the zero UUID isn't supported (`00000000-0000-0000-0000-000000000000`).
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
   * Gets details of the specified `CdnEdgeExtension` resource.
   * (cdnEdgeExtensions.get)
   *
   * @param string $name Required. The name of the `CdnEdgeExtension` resource to
   * get. It must be in the `projects/{project}/locations/{location}/cdnEdgeExtens
   * ions/{cdn_edge_extension}` format.
   * @param array $optParams Optional parameters.
   * @return CdnEdgeExtension
   * @throws \Google\Service\Exception
   */
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CdnEdgeExtension::class);
  }
  /**
   * Lists `CdnEdgeExtension` resources in a given project and location.
   * (cdnEdgeExtensions.listProjectsLocationsCdnEdgeExtensions)
   *
   * @param string $parent Required. The project and location from which the
   * `CdnEdgeExtension` resources are listed. These values are specified in the
   * following format: `projects/{project}/locations/{location}`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string filter Optional. Specifies a filter expression that
   * restricts the resources listed in the response. The expression must be of the
   * form ` `, where `` is a field name (in `snake_case` or `camelCase`) and `` is
   * one of `<`, `>`, `<=`, `>=`, `!=`, `=`, or `:` (the `HAS` operator). Multiple
   * expressions can be combined using `AND`, `OR`, and `NOT`. For example,
   * `extension_chains.name = "my-chain"` or `labels.env = "prod"`.
   * @opt_param string orderBy Optional. Comma-separated list of fields by which
   * you can sort the results.
   * @opt_param int pageSize Optional. Requested page size. The server might
   * return fewer items than requested. If unspecified, the server picks an
   * appropriate default.
   * @opt_param string pageToken Optional. A token identifying a page of results
   * that the server returns.
   * @return ListCdnEdgeExtensionsResponse
   * @throws \Google\Service\Exception
   */
  public function listProjectsLocationsCdnEdgeExtensions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCdnEdgeExtensionsResponse::class);
  }
  /**
   * Updates the parameters of the specified `CdnEdgeExtension` resource.
   * (cdnEdgeExtensions.patch)
   *
   * @param string $name Required. Identifier. Name of the `CdnEdgeExtension`
   * resource in the following format: `projects/{project}/locations/{location}/cd
   * nEdgeExtensions/{cdn_edge_extension}`.
   * @param CdnEdgeExtension $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string requestId Optional. An ID to identify requests. Specify a
   * unique request ID so that if you must retry your request, the server can
   * ignore the request if it has already been completed. The server guarantees
   * this behavior for at least 60 minutes after the first request. For example,
   * consider a situation where you make an initial request and the request times
   * out. If you make the request again with the same request ID, the server
   * ignores the second request. This prevents clients from accidentally creating
   * duplicate commitments. The request ID must be a valid UUID with the exception
   * that the zero UUID isn't supported (`00000000-0000-0000-0000-000000000000`).
   * @opt_param string updateMask Optional. Used to specify the fields to be
   * overwritten in the `CdnEdgeExtension` resource by the update. The fields
   * specified in the `update_mask` are relative to the resource, not the full
   * request. A field is overwritten if it is in the mask. If the user does not
   * specify a mask, then all fields are overwritten.
   * @return Operation
   * @throws \Google\Service\Exception
   */
  public function patch($name, CdnEdgeExtension $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ProjectsLocationsCdnEdgeExtensions::class, 'Google_Service_NetworkServices_Resource_ProjectsLocationsCdnEdgeExtensions');
