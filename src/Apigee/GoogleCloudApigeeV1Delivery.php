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

namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Delivery extends \Google\Model
{
  /**
   * Defaults to `HEADER`.
   */
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  /**
   * An HTTP header.
   */
  public const TYPE_HEADER = 'HEADER';
  /**
   * A URL query parameter.
   */
  public const TYPE_QUERY_PARAM = 'QUERY_PARAM';
  /**
   * A cookie.
   */
  public const TYPE_COOKIE = 'COOKIE';
  /**
   * Optional. Whether the caller's inbound `Authorization` header is kept on
   * the outbound request. Defaults to false, so the header is stripped, which
   * enforces the MCP no-token-passthrough rule.
   *
   * @var bool
   */
  public $incomingAuthHeaderPreserved;
  /**
   * Optional. Name of the header, query parameter or cookie. Defaults to
   * `Authorization`.
   *
   * @var string
   */
  public $parameter;
  /**
   * Optional. Value prefix. Unset applies the default `Bearer ` for `HEADER`;
   * an explicit empty string sends the credential with no prefix.
   *
   * @var string
   */
  public $prefix;
  /**
   * Optional. Where the credential goes.
   *
   * @var string
   */
  public $type;

  /**
   * Optional. Whether the caller's inbound `Authorization` header is kept on
   * the outbound request. Defaults to false, so the header is stripped, which
   * enforces the MCP no-token-passthrough rule.
   *
   * @param bool $incomingAuthHeaderPreserved
   */
  public function setIncomingAuthHeaderPreserved($incomingAuthHeaderPreserved)
  {
    $this->incomingAuthHeaderPreserved = $incomingAuthHeaderPreserved;
  }
  /**
   * @return bool
   */
  public function getIncomingAuthHeaderPreserved()
  {
    return $this->incomingAuthHeaderPreserved;
  }
  /**
   * Optional. Name of the header, query parameter or cookie. Defaults to
   * `Authorization`.
   *
   * @param string $parameter
   */
  public function setParameter($parameter)
  {
    $this->parameter = $parameter;
  }
  /**
   * @return string
   */
  public function getParameter()
  {
    return $this->parameter;
  }
  /**
   * Optional. Value prefix. Unset applies the default `Bearer ` for `HEADER`;
   * an explicit empty string sends the credential with no prefix.
   *
   * @param string $prefix
   */
  public function setPrefix($prefix)
  {
    $this->prefix = $prefix;
  }
  /**
   * @return string
   */
  public function getPrefix()
  {
    return $this->prefix;
  }
  /**
   * Optional. Where the credential goes.
   *
   * Accepted values: TYPE_UNSPECIFIED, HEADER, QUERY_PARAM, COOKIE
   *
   * @param self::TYPE_* $type
   */
  public function setType($type)
  {
    $this->type = $type;
  }
  /**
   * @return self::TYPE_*
   */
  public function getType()
  {
    return $this->type;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudApigeeV1Delivery::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Delivery');
