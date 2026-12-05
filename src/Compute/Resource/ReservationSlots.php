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

namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\ReservationSlot;
use Google\Service\Compute\ReservationSlotsGetResponse;
use Google\Service\Compute\ReservationSlotsGetVersionRequest;
use Google\Service\Compute\ReservationSlotsListResponse;

/**
 * The "reservationSlots" collection of methods.
 * Typical usage is:
 *  <code>
 *   $computeService = new Google\Service\Compute(...);
 *   $reservationSlots = $computeService->reservationSlots;
 *  </code>
 */
class ReservationSlots extends \Google\Service\Resource
{
  protected $apiVersion = '2026-11-01';

  /**
   * Retrieves information about the specified reservation slot.
   * (reservationSlots.get)
   *
   * @param string $project The project ID for this request.
   * @param string $zone The name of the zone for this request, formatted as
   * RFC1035.
   * @param string $parentName The name of the parent reservation and parent
   * block, formatted as reservations/{reservation_name}/reservationBlocks/{reserv
   * ation_block_name}/reservationSubBlocks/{reservation_sub_block_name}
   * @param string $reservationSlot The name of the reservation slot, formatted as
   * RFC1035 or a resource ID number.
   * @param array $optParams Optional parameters.
   * @return ReservationSlotsGetResponse
   * @throws \Google\Service\Exception
   */
  public function get($project, $zone, $parentName, $reservationSlot, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'parentName' => $parentName, 'reservationSlot' => $reservationSlot];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ReservationSlotsGetResponse::class);
  }
  /**
   * Get health info on a reservation slot. (reservationSlots.getHealth)
   *
   * @param string $project Project ID for this request.
   * @param string $zone Name of the zone for this request. Zone name should
   * conform to RFC1035.
   * @param string $parentName The name of the parent reservation, parent block
   * and parent sub-block. In the format of reservations/{reservation_name}/reserv
   * ationBlocks/{reservation_block_name}/reservationSubBlocks/{reservation_sub_bl
   * ock_name}
   * @param string $reservationSlot The name of the reservation slot. Name should
   * conform to RFC1035 or be a resource ID.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string requestId An optional request ID to identify requests.
   * @return Operation
   * @throws \Google\Service\Exception
   */
  public function getHealth($project, $zone, $parentName, $reservationSlot, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'parentName' => $parentName, 'reservationSlot' => $reservationSlot];
    $params = array_merge($params, $optParams);
    return $this->call('getHealth', [$params], Operation::class);
  }
  /**
   * Allows customers to get SBOM versions of a reservation slot.
   * (reservationSlots.getVersion)
   *
   * @param string $project Project ID for this request.
   * @param string $zone Name of the zone for this request. Zone name should
   * conform to RFC1035.
   * @param string $parentName The name of the parent reservation and parent
   * block. In the format of reservations/{reservation_name}/reservationBlocks/{re
   * servation_block_name}/reservationSubBlocks/{reservation_sub_block_name}
   * @param string $reservationSlot The name of the reservation slot. Name should
   * conform to RFC1035 or be a resource ID.
   * @param ReservationSlotsGetVersionRequest $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string requestId An optional request ID to identify requests.
   * Specify a unique request ID so that if you must retry your request, the
   * server will know to ignore the request if it has already been completed.
   *
   * For example, consider a situation where you make an initial request and the
   * request times out. If you make the request again with the same request ID,
   * the server can check if original operation with the same request ID was
   * received, and if so, will ignore the second request. This prevents clients
   * from accidentally creating duplicate commitments.
   *
   * The request ID must be a valid UUID with the exception that zero UUID is not
   * supported (00000000-0000-0000-0000-000000000000).
   * @return Operation
   * @throws \Google\Service\Exception
   */
  public function getVersion($project, $zone, $parentName, $reservationSlot, ReservationSlotsGetVersionRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'parentName' => $parentName, 'reservationSlot' => $reservationSlot, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('getVersion', [$params], Operation::class);
  }
  /**
   * Retrieves a list of reservation slots under a single reservation.
   * (reservationSlots.listReservationSlots)
   *
   * @param string $project The project ID for this request.
   * @param string $zone The name of the zone for this request, formatted as
   * RFC1035.
   * @param string $parentName The name of the parent reservation and parent
   * block, formatted as reservations/{reservation_name}/reservationBlocks/{reserv
   * ation_block_name}/reservationSubBlocks/{reservation_sub_block_name}
   * @param array $optParams Optional parameters.
   *
   * @opt_param string filter A filter expression that filters resources listed in
   * the response. Most Compute resources support two types of filter expressions:
   * expressions that support regular expressions and expressions that follow API
   * improvement proposal AIP-160. These two types of filter expressions cannot be
   * mixed in one request.
   *
   * If you want to use AIP-160, your expression must specify the field name, an
   * operator, and the value that you want to use for filtering. The value must be
   * a string, a number, or a boolean. The operator must be either `=`, `!=`, `>`,
   * `<`, `<=`, `>=` or `:`.
   *
   * For example, if you are filtering Compute Engine instances, you can exclude
   * instances named `example-instance` by specifying `name != example-instance`.
   *
   * The `:*` comparison can be used to test whether a key has been defined. For
   * example, to find all objects with `owner` label use: ``` labels.owner:* ```
   *
   * You can also filter nested fields. For example, you could specify
   * `scheduling.automaticRestart = false` to include instances only if they are
   * not scheduled for automatic restarts. You can use filtering on nested fields
   * to filter based onresource labels.
   *
   * To filter on multiple expressions, provide each separate expression within
   * parentheses. For example: ``` (scheduling.automaticRestart = true)
   * (cpuPlatform = "Intel Skylake") ``` By default, each expression is an `AND`
   * expression. However, you can include `AND` and `OR` expressions explicitly.
   * For example: ``` (cpuPlatform = "Intel Skylake") OR (cpuPlatform = "Intel
   * Broadwell") AND (scheduling.automaticRestart = true) ```
   *
   * If you want to use a regular expression, use the `eq` (equal) or `ne` (not
   * equal) operator against a single un-parenthesized expression with or without
   * quotes or against multiple parenthesized expressions. Examples:
   *
   * `fieldname eq unquoted literal` `fieldname eq 'single quoted literal'`
   * `fieldname eq "double quoted literal"` `(fieldname1 eq literal) (fieldname2
   * ne "literal")`
   *
   * The literal value is interpreted as a regular expression using GoogleRE2
   * library syntax. The literal value must match the entire field.
   *
   * For example, to filter for instances that do not end with name "instance",
   * you would use `name ne .*instance`.
   *
   * You cannot combine constraints on multiple fields using regular expressions.
   *
   * Note: For non-aggregated `list` requests, `filter` and `orderBy` cannot be
   * combined in the same request.
   * @opt_param string maxResults The maximum number of results per page that
   * should be returned. If the number of available results is larger than
   * `maxResults`, Compute Engine returns a `nextPageToken` that can be used to
   * get the next page of results in subsequent list requests. Acceptable values
   * are `0` to `500`, inclusive. (Default: `500`)
   * @opt_param string orderBy Sorts list results by a certain order. By default,
   * results are returned in alphanumerical order based on the resource name.
   *
   * You can also sort results in descending order based on the creation timestamp
   * using `orderBy="creationTimestamp desc"`. This sorts results based on the
   * `creationTimestamp` field in reverse chronological order (newest result
   * first). Use this to sort resources like operations so that the newest
   * operation is returned first.
   *
   * Currently, only sorting by `name` (or `name asc`) and `creationTimestamp
   * desc` is supported. Sorting by `name desc` or `creationTimestamp` (which
   * defaults to ascending order) is not supported.
   *
   * For `aggregatedList` requests, `orderBy` sorts resources within each
   * individual location (`zones`, `regions`, or `global`) rather than across all
   * locations. For non-aggregated `list` requests, `orderBy` cannot be combined
   * with `filter` in the same request.
   * @opt_param string pageToken Specifies a page token to use. Set `pageToken` to
   * the `nextPageToken` returned by a previous list request to get the next page
   * of results.
   * @return ReservationSlotsListResponse
   * @throws \Google\Service\Exception
   */
  public function listReservationSlots($project, $zone, $parentName, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'parentName' => $parentName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ReservationSlotsListResponse::class);
  }
  /**
   * Update a reservation slot in the specified sub-block.
   * (reservationSlots.update)
   *
   * @param string $project The project ID for this request.
   * @param string $zone The name of the zone for this request, formatted as
   * RFC1035.
   * @param string $parentName The name of the sub-block resource.
   * @param string $reservationSlot The name of the slot resource.
   * @param ReservationSlot $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string updateMask The fields to be updated as part of this
   * request.
   * @return Operation
   * @throws \Google\Service\Exception
   */
  public function update($project, $zone, $parentName, $reservationSlot, ReservationSlot $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'parentName' => $parentName, 'reservationSlot' => $reservationSlot, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Operation::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ReservationSlots::class, 'Google_Service_Compute_Resource_ReservationSlots');
