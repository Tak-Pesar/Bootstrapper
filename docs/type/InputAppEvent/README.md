[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputAppEvent

# InputAppEvent

Object contains info about an event that occurred in the application

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputAppEvent/](https://tl.liveproto.dev/type/InputAppEvent/)
* Telegram docs : [core.telegram.org/type/InputAppEvent](https://core.telegram.org/type/InputAppEvent)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputAppEvent`](../../constructor/inputAppEvent/README.md) | `#1d1b1245` | Event that occurred in the application |

## Signature

```tl
inputAppEvent#1d1b1245 time:double type:string peer:long data:JSONValue = InputAppEvent;
```

## Used by

### Accepted by 1

[`help.saveAppLog`](../../method/help.saveAppLog/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
