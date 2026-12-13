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

namespace Google\Service\BigQueryConnectionService;

class McpProperties extends \Google\Model
{
  /**
   * No tool restriction specified. Defaults to `READ_ONLY_TOOLS`.
   */
  public const ALLOWED_TOOLS_ALLOWED_TOOLS_UNSPECIFIED = 'ALLOWED_TOOLS_UNSPECIFIED';
  /**
   * Only read-only tools are allowed to be executed.
   */
  public const ALLOWED_TOOLS_READ_ONLY_TOOLS = 'READ_ONLY_TOOLS';
  /**
   * All tools (both read and write) are allowed to be executed.
   */
  public const ALLOWED_TOOLS_ALL_TOOLS = 'ALL_TOOLS';
  /**
   * Optional. Specifies which tools on the remote MCP server can be called. If
   * omitted or set to `ALLOWED_TOOLS_UNSPECIFIED`, defaults to
   * `READ_ONLY_TOOLS`.
   *
   * @var string
   */
  public $allowedTools;
  protected $oauthConfigType = OAuthConfig::class;
  protected $oauthConfigDataType = '';
  /**
   * Optional. The base URL of the remote MCP server, including the `https://`
   * scheme, host, and optional path (for example,
   * `https://example.googleapis.com/mcp`).
   *
   * @var string
   */
  public $serverUrl;

  /**
   * Optional. Specifies which tools on the remote MCP server can be called. If
   * omitted or set to `ALLOWED_TOOLS_UNSPECIFIED`, defaults to
   * `READ_ONLY_TOOLS`.
   *
   * Accepted values: ALLOWED_TOOLS_UNSPECIFIED, READ_ONLY_TOOLS, ALL_TOOLS
   *
   * @param self::ALLOWED_TOOLS_* $allowedTools
   */
  public function setAllowedTools($allowedTools)
  {
    $this->allowedTools = $allowedTools;
  }
  /**
   * @return self::ALLOWED_TOOLS_*
   */
  public function getAllowedTools()
  {
    return $this->allowedTools;
  }
  /**
   * Optional. OAuth 2.0 configuration for authenticating to the remote MCP
   * server.
   *
   * @param OAuthConfig $oauthConfig
   */
  public function setOauthConfig(OAuthConfig $oauthConfig)
  {
    $this->oauthConfig = $oauthConfig;
  }
  /**
   * @return OAuthConfig
   */
  public function getOauthConfig()
  {
    return $this->oauthConfig;
  }
  /**
   * Optional. The base URL of the remote MCP server, including the `https://`
   * scheme, host, and optional path (for example,
   * `https://example.googleapis.com/mcp`).
   *
   * @param string $serverUrl
   */
  public function setServerUrl($serverUrl)
  {
    $this->serverUrl = $serverUrl;
  }
  /**
   * @return string
   */
  public function getServerUrl()
  {
    return $this->serverUrl;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(McpProperties::class, 'Google_Service_BigQueryConnectionService_McpProperties');
