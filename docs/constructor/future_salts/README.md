[Overview](../../README.md) / [Constructors](../../constructors.md) / [mtproto](../../constructors.md#mtproto) / future\_salts

# future\_salts

```tl
future_salts#ae500895 req_msg_id:long now:int salts:vector<future_salt> = FutureSalts;
```

* ID : `#ae500895`
* Schema : MTProto
* LiveProto TL : [tl.liveproto.dev/constructor/future\_salts/](https://tl.liveproto.dev/constructor/future_salts/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `req_msg_id` | `long` | Required |  |
| `now` | `int` | Required |  |
| `salts` | `vector<`[`future_salt`](../../constructor/future_salt/README.md)`>` | Required |  |

## Type

[`FutureSalts`](../../type/FutureSalts/README.md)

## Related

[`future_salt`](../../constructor/future_salt/README.md) , [`bad_server_salt`](../../constructor/bad_server_salt/README.md)

## Layer history

* [Layer 54](../../layer/54/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
