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

namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\InventorySource;
use Google\Service\DisplayVideo\ListInventorySourceDealsResponse;

/**
 * The "inventorySources" collection of methods.
 * Typical usage is:
 *  <code>
 *   $displayvideoService = new Google\Service\DisplayVideo(...);
 *   $inventorySources = $displayvideoService->advertisers_inventorySources;
 *  </code>
 */
class AdvertisersInventorySources extends \Google\Service\Resource
{
  /**
   * Gets an inventory source deal. (inventorySources.get)
   *
   * @param string $advertiserId The ID of the DV360 advertiser.
   * @param string $inventorySourceId Required. The ID of the inventory source
   * deal to fetch.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string partnerId The ID of the DV360 partner.
   * @return InventorySource
   * @throws \Google\Service\Exception
   */
  public function get($advertiserId, $inventorySourceId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'inventorySourceId' => $inventorySourceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], InventorySource::class);
  }
  /**
   * Lists inventory source deals.
   * (inventorySources.listAdvertisersInventorySources)
   *
   * @param string $advertiserId The ID of the DV360 advertiser.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string filter Optional. Allows filtering by inventory source
   * fields. Supported syntax: * Filter expressions are made up of one or more
   * restrictions. * Restrictions can be combined by `AND` or `OR` logical
   * operators. A sequence of restrictions implicitly uses `AND`. * A restriction
   * has the form of `{field} {operator} {value}`. * All fields must use the
   * `EQUALS (=)` operator. Supported fields: * `status.entityStatus` *
   * `commitment` * `deliveryMethod` * `rateDetails.rateType` * `exchange`
   * Examples: * All active inventory sources:
   * `status.entityStatus="ENTITY_STATUS_ACTIVE"` * Inventory sources belonging to
   * Google Ad Manager or Rubicon exchanges:
   * `exchange="EXCHANGE_GOOGLE_AD_MANAGER" OR exchange="EXCHANGE_RUBICON"` The
   * length of this field should be no more than 500 characters. Reference our
   * [filter `LIST` requests](/display-video/api/guides/how-tos/filters) guide for
   * more information.
   * @opt_param string orderBy Optional. Field by which to sort the list.
   * Acceptable values are: * `displayName` (default) The default sorting order is
   * ascending. To specify descending order for a field, a suffix "desc" should be
   * added to the field name. For example, `displayName desc`.
   * @opt_param int pageSize Optional. Requested page size. Must be between `1`
   * and `200`. If unspecified will default to `100`.
   * @opt_param string pageToken Optional. A token identifying a page of results
   * the server should return. Typically, this is the value of next_page_token
   * returned from the previous call to `ListInventorySources` method. If not
   * specified, the first page of results will be returned.
   * @opt_param string partnerId The ID of the DV360 partner.
   * @return ListInventorySourceDealsResponse
   * @throws \Google\Service\Exception
   */
  public function listAdvertisersInventorySources($advertiserId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListInventorySourceDealsResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(AdvertisersInventorySources::class, 'Google_Service_DisplayVideo_Resource_AdvertisersInventorySources');
