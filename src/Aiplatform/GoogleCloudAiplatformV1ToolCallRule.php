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

namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ToolCallRule extends \Google\Collection
{
  protected $collection_key = 'parameters';
  /**
   * Required. The CEL expression, as written. It must evaluate to a boolean:
   * `true` allows the call and `false` denies it. It reads an argument of the
   * tool defined in `tool_definition` as `toolCall.`, and the text of the
   * latest user turn that has text as `request.prompt`. An argument is readable
   * only if its name is a valid CEL identifier, so an argument such as `user-
   * id` can't be read. For example: `toolCall.amount <= 100 &&
   * toolCall.currency == "USD"`.
   *
   * @var string
   */
  public $expression;
  /**
   * Output only. The expression the runtime evaluates: `expression` with each
   * integer literal that is compared with a `DOUBLE` value rewritten as a
   * double (for example, `100` becomes `100.0`). Equal to `expression` when
   * nothing needs rewriting.
   *
   * @var string
   */
  public $normalizedExpression;
  protected $parametersType = GoogleCloudAiplatformV1ToolCallRuleParameterDeclaration::class;
  protected $parametersDataType = 'array';
  /**
   * Optional. The definition of the tool the rule governs, as the MCP server
   * returns it in a `tools/list` result: an object with the tool's `name` and
   * its `inputSchema`, a JSON Schema. `name` must match the tool in the
   * policy's `mcp_tools`. The server reads `inputSchema` to derive
   * `parameters`, and stores the definition so that an update can change
   * `expression` alone. Other members of the object are kept but not read.
   *
   * @var array[]
   */
  public $toolDefinition;

  /**
   * Required. The CEL expression, as written. It must evaluate to a boolean:
   * `true` allows the call and `false` denies it. It reads an argument of the
   * tool defined in `tool_definition` as `toolCall.`, and the text of the
   * latest user turn that has text as `request.prompt`. An argument is readable
   * only if its name is a valid CEL identifier, so an argument such as `user-
   * id` can't be read. For example: `toolCall.amount <= 100 &&
   * toolCall.currency == "USD"`.
   *
   * @param string $expression
   */
  public function setExpression($expression)
  {
    $this->expression = $expression;
  }
  /**
   * @return string
   */
  public function getExpression()
  {
    return $this->expression;
  }
  /**
   * Output only. The expression the runtime evaluates: `expression` with each
   * integer literal that is compared with a `DOUBLE` value rewritten as a
   * double (for example, `100` becomes `100.0`). Equal to `expression` when
   * nothing needs rewriting.
   *
   * @param string $normalizedExpression
   */
  public function setNormalizedExpression($normalizedExpression)
  {
    $this->normalizedExpression = $normalizedExpression;
  }
  /**
   * @return string
   */
  public function getNormalizedExpression()
  {
    return $this->normalizedExpression;
  }
  /**
   * Output only. A declaration for each tool argument that `expression` reads,
   * derived from `tool_definition`. Arguments the expression doesn't read are
   * not declared and are not checked.
   *
   * @param GoogleCloudAiplatformV1ToolCallRuleParameterDeclaration[] $parameters
   */
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  /**
   * @return GoogleCloudAiplatformV1ToolCallRuleParameterDeclaration[]
   */
  public function getParameters()
  {
    return $this->parameters;
  }
  /**
   * Optional. The definition of the tool the rule governs, as the MCP server
   * returns it in a `tools/list` result: an object with the tool's `name` and
   * its `inputSchema`, a JSON Schema. `name` must match the tool in the
   * policy's `mcp_tools`. The server reads `inputSchema` to derive
   * `parameters`, and stores the definition so that an update can change
   * `expression` alone. Other members of the object are kept but not read.
   *
   * @param array[] $toolDefinition
   */
  public function setToolDefinition($toolDefinition)
  {
    $this->toolDefinition = $toolDefinition;
  }
  /**
   * @return array[]
   */
  public function getToolDefinition()
  {
    return $this->toolDefinition;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudAiplatformV1ToolCallRule::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ToolCallRule');
