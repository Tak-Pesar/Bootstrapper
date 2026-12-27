[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / receivedQueue

# messages.receivedQueue

```tl
messages.receivedQueue#55a5bb66 max_qts:int = Vector<long>;
```

* ID : `#55a5bb66`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.receivedQueue/](https://tl.liveproto.dev/method/messages.receivedQueue/)
* Telegram docs : [core.telegram.org/method/messages.receivedQueue](https://core.telegram.org/method/messages.receivedQueue)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `max_qts` | `int` | Required | Maximum qts value available at the client |

## Result

`Vector<long>`

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MAX_QTS_INVALID` | The specified max\_qts is invalid |
| 500 | `MSG_WAIT_FAILED` | A waiting call returned an error |

## Related

[`messages.receivedMessages`](../../method/messages.receivedMessages/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
