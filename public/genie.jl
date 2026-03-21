using Genie, Genie.Renderer.Json

route("/api/powitanie") do
  json(Dict("wiadomosc" => "Witaj z serwera Julia!"))
end

up(8001,  async=false)
