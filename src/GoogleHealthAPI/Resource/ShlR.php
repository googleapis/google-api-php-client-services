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

namespace Google\Service\GoogleHealthAPI\Resource;

use Google\Service\GoogleHealthAPI\HttpBody;

/**
 * The "r" collection of methods.
 * Typical usage is:
 *  <code>
 *   $healthService = new Google\Service\GoogleHealthAPI(...);
 *   $r = $healthService->shl_r;
 *  </code>
 */
class ShlR extends \Google\Service\Resource
{
  /**
   * Forward a resource request for a given SHL (r.get)
   *
   * @param string $externalShlId Required. External ID mapping to a URL token
   * that resolves to a SMART Health Link.
   * @param string $resourceToken Required. Encoded, encrypted message containing
   * resource access details
   * @param array $optParams Optional parameters.
   * @return HttpBody
   * @throws \Google\Service\Exception
   */
  public function get($externalShlId, $resourceToken, $optParams = [])
  {
    $params = ['externalShlId' => $externalShlId, 'resourceToken' => $resourceToken];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], HttpBody::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ShlR::class, 'Google_Service_GoogleHealthAPI_Resource_ShlR');
