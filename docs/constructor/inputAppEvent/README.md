[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputAppEvent

# inputAppEvent

Event that occurred in the application

```tl
inputAppEvent#1d1b1245 time:double type:string peer:long data:JSONValue = InputAppEvent;
```

* ID : `#1d1b1245`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputAppEvent/](https://tl.liveproto.dev/constructor/inputAppEvent/)
* Telegram docs : [core.telegram.org/constructor/inputAppEvent](https://core.telegram.org/constructor/inputAppEvent)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `time` | `double` | Required | Client's exact timestamp for the event |
| `type` | `string` | Required | Type of event |
| `peer` | `long` | Required | Arbitrary numeric value for more convenient selection of certain event types, or events referring to a certain object |
| `data` | [`JSONValue`](../../type/JSONValue/README.md) | Required | Details of the event |

## Type

[`InputAppEvent`](../../type/InputAppEvent/README.md)

## Related

[`inputBotAppID`](../../constructor/inputBotAppID/README.md) , [`inputBotAppShortName`](../../constructor/inputBotAppShortName/README.md) , [`botApp`](../../constructor/botApp/README.md) , [`inputChannel`](../../constructor/inputChannel/README.md) , [`inputDocument`](../../constructor/inputDocument/README.md) , [`inputFile`](../../constructor/inputFile/README.md) , [`inputPhoto`](../../constructor/inputPhoto/README.md) , [`inputTheme`](../../constructor/inputTheme/README.md)

## Layer history

* [Layer 90](../../layer/90/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
