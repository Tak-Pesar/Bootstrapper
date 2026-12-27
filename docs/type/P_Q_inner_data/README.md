[Overview](../../README.md) / [Types](../../types.md) / [mtproto](../../types.md#mtproto) / P\_Q\_inner\_data

# P\_Q\_inner\_data

* Schema : MTProto
* LiveProto TL : [tl.liveproto.dev/type/P\_Q\_inner\_data/](https://tl.liveproto.dev/type/P_Q_inner_data/)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`p_q_inner_data`](../../constructor/p_q_inner_data/README.md) | `#83c95aec` |  |
| [`p_q_inner_data_dc`](../../constructor/p_q_inner_data_dc/README.md) | `#a9f55f95` |  |
| [`p_q_inner_data_temp`](../../constructor/p_q_inner_data_temp/README.md) | `#3c6a84d4` |  |
| [`p_q_inner_data_temp_dc`](../../constructor/p_q_inner_data_temp_dc/README.md) | `#56fddf88` |  |

## Signature

```tl
p_q_inner_data#83c95aec pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 = P_Q_inner_data;
p_q_inner_data_dc#a9f55f95 pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 dc:int = P_Q_inner_data;
p_q_inner_data_temp#3c6a84d4 pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 expires_in:int = P_Q_inner_data;
p_q_inner_data_temp_dc#56fddf88 pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 dc:int expires_in:int = P_Q_inner_data;
```

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
