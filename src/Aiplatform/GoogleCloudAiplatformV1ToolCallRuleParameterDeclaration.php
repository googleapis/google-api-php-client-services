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

class GoogleCloudAiplatformV1ToolCallRuleParameterDeclaration extends \Google\Collection
{
  /**
   * Not specified. A declaration must set a type.
   */
  public const ELEMENT_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  /**
   * A string.
   */
  public const ELEMENT_TYPE_STRING = 'STRING';
  /**
   * A 64-bit signed integer.
   */
  public const ELEMENT_TYPE_INT = 'INT';
  /**
   * A double-precision floating-point number.
   */
  public const ELEMENT_TYPE_DOUBLE = 'DOUBLE';
  /**
   * A boolean.
   */
  public const ELEMENT_TYPE_BOOL = 'BOOL';
  /**
   * A timestamp, sent in the tool call as an RFC 3339 string.
   */
  public const ELEMENT_TYPE_TIMESTAMP = 'TIMESTAMP';
  /**
   * A list. `element_type` gives the type of its elements.
   */
  public const ELEMENT_TYPE_LIST = 'LIST';
  /**
   * An object. `fields` declares its properties.
   */
  public const ELEMENT_TYPE_MESSAGE = 'MESSAGE';
  /**
   * Not specified. A declaration must set a type.
   */
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  /**
   * A string.
   */
  public const TYPE_STRING = 'STRING';
  /**
   * A 64-bit signed integer.
   */
  public const TYPE_INT = 'INT';
  /**
   * A double-precision floating-point number.
   */
  public const TYPE_DOUBLE = 'DOUBLE';
  /**
   * A boolean.
   */
  public const TYPE_BOOL = 'BOOL';
  /**
   * A timestamp, sent in the tool call as an RFC 3339 string.
   */
  public const TYPE_TIMESTAMP = 'TIMESTAMP';
  /**
   * A list. `element_type` gives the type of its elements.
   */
  public const TYPE_LIST = 'LIST';
  /**
   * An object. `fields` declares its properties.
   */
  public const TYPE_MESSAGE = 'MESSAGE';
  protected $collection_key = 'fields';
  /**
   * Output only. The type of the elements of a `LIST`: `STRING`, `INT`,
   * `DOUBLE`, `BOOL`, or `TIMESTAMP`. Set only when `type` is `LIST`.
   *
   * @var string
   */
  public $elementType;
  protected $fieldsType = GoogleCloudAiplatformV1ToolCallRuleParameterDeclaration::class;
  protected $fieldsDataType = 'array';
  /**
   * Output only. The argument's name in the tool's input schema. The expression
   * reads a top-level argument as `toolCall.`, and a property of an object
   * argument as `toolCall..`.
   *
   * @var string
   */
  public $name;
  /**
   * Output only. Whether the tool's input schema lists the argument as
   * required. When `false`, a call can omit the argument or send it as null, so
   * the expression must use `has()` before it reads the argument, for example
   * `!has(toolCall.limit) || toolCall.limit <= 10`. When `true`, a call that
   * omits the argument is blocked.
   *
   * @var bool
   */
  public $required;
  /**
   * Output only. The type the argument must have.
   *
   * @var string
   */
  public $type;

  /**
   * Output only. The type of the elements of a `LIST`: `STRING`, `INT`,
   * `DOUBLE`, `BOOL`, or `TIMESTAMP`. Set only when `type` is `LIST`.
   *
   * Accepted values: TYPE_UNSPECIFIED, STRING, INT, DOUBLE, BOOL, TIMESTAMP,
   * LIST, MESSAGE
   *
   * @param self::ELEMENT_TYPE_* $elementType
   */
  public function setElementType($elementType)
  {
    $this->elementType = $elementType;
  }
  /**
   * @return self::ELEMENT_TYPE_*
   */
  public function getElementType()
  {
    return $this->elementType;
  }
  /**
   * Output only. The properties of an object that the expression reads. Set
   * only when `type` is `MESSAGE`.
   *
   * @param GoogleCloudAiplatformV1ToolCallRuleParameterDeclaration[] $fields
   */
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  /**
   * @return GoogleCloudAiplatformV1ToolCallRuleParameterDeclaration[]
   */
  public function getFields()
  {
    return $this->fields;
  }
  /**
   * Output only. The argument's name in the tool's input schema. The expression
   * reads a top-level argument as `toolCall.`, and a property of an object
   * argument as `toolCall..`.
   *
   * @param string $name
   */
  public function setName($name)
  {
    $this->name = $name;
  }
  /**
   * @return string
   */
  public function getName()
  {
    return $this->name;
  }
  /**
   * Output only. Whether the tool's input schema lists the argument as
   * required. When `false`, a call can omit the argument or send it as null, so
   * the expression must use `has()` before it reads the argument, for example
   * `!has(toolCall.limit) || toolCall.limit <= 10`. When `true`, a call that
   * omits the argument is blocked.
   *
   * @param bool $required
   */
  public function setRequired($required)
  {
    $this->required = $required;
  }
  /**
   * @return bool
   */
  public function getRequired()
  {
    return $this->required;
  }
  /**
   * Output only. The type the argument must have.
   *
   * Accepted values: TYPE_UNSPECIFIED, STRING, INT, DOUBLE, BOOL, TIMESTAMP,
   * LIST, MESSAGE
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
class_alias(GoogleCloudAiplatformV1ToolCallRuleParameterDeclaration::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ToolCallRuleParameterDeclaration');
