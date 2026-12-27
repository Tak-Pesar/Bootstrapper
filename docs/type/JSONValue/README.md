[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / JSONValue

# JSONValue

JSON value

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/JSONValue/](https://tl.liveproto.dev/type/JSONValue/)
* Telegram docs : [core.telegram.org/type/JSONValue](https://core.telegram.org/type/JSONValue)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`jsonNull`](../../constructor/jsonNull/README.md) | `#3f6d7b68` | null JSON value |
| [`jsonBool`](../../constructor/jsonBool/README.md) | `#c7345e6a` | JSON boolean value |
| [`jsonNumber`](../../constructor/jsonNumber/README.md) | `#2be0dfa4` | JSON numeric value |
| [`jsonString`](../../constructor/jsonString/README.md) | `#b71e767a` | JSON string |
| [`jsonArray`](../../constructor/jsonArray/README.md) | `#f7444763` | JSON array |
| [`jsonObject`](../../constructor/jsonObject/README.md) | `#99c1d49d` | JSON object value |

## Signature

```tl
jsonNull#3f6d7b68 = JSONValue;
jsonBool#c7345e6a value:Bool = JSONValue;
jsonNumber#2be0dfa4 value:double = JSONValue;
jsonString#b71e767a value:string = JSONValue;
jsonArray#f7444763 value:Vector<JSONValue> = JSONValue;
jsonObject#99c1d49d value:Vector<JSONObjectValue> = JSONValue;
```

## Used by

### Accepted by 1

[`initConnection`](../../method/initConnection/README.md)

### Contained in 4

[`help.appConfig`](../../constructor/help.appConfig/README.md) , [`inputAppEvent`](../../constructor/inputAppEvent/README.md) , [`jsonArray`](../../constructor/jsonArray/README.md) , [`jsonObjectValue`](../../constructor/jsonObjectValue/README.md)

## Layer history

* [Layer 90](../../layer/90/README.md) : Added
