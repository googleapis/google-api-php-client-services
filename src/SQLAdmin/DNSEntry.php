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

namespace Google\Service\SQLAdmin;

class DNSEntry extends \Google\Model
{
  /**
   * Required. The DNS name.
   *
   * @var string
   */
  public $dns;
  /**
   * Required. The IP address.
   *
   * @var string
   */
  public $ipv4Address;

  /**
   * Required. The DNS name.
   *
   * @param string $dns
   */
  public function setDns($dns)
  {
    $this->dns = $dns;
  }
  /**
   * @return string
   */
  public function getDns()
  {
    return $this->dns;
  }
  /**
   * Required. The IP address.
   *
   * @param string $ipv4Address
   */
  public function setIpv4Address($ipv4Address)
  {
    $this->ipv4Address = $ipv4Address;
  }
  /**
   * @return string
   */
  public function getIpv4Address()
  {
    return $this->ipv4Address;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(DNSEntry::class, 'Google_Service_SQLAdmin_DNSEntry');
