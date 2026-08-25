using System.Diagnostics;
using Microsoft.AspNetCore.Mvc;
using SDEA2CreditApp.Models;

namespace SDEA2CreditApp.Controllers;

public class HomeController : Controller
{
    private readonly IConfiguration _configuration;
    private readonly ILogger<HomeController> _logger;

    public HomeController(IConfiguration configuration, ILogger<HomeController> logger)
    {
        _configuration = configuration;
        _logger = logger;
    }

    public IActionResult Index()
    {
        ViewBag.AppMessage = _configuration["APP_MESSAGE"];
        return View(new AdditionViewModel());
    }

    [HttpPost]
    [ValidateAntiForgeryToken]
    public IActionResult Index(AdditionViewModel model)
    {
        ViewBag.AppMessage = _configuration["APP_MESSAGE"];

        if (!ModelState.IsValid)
        {
            return View(model);
        }

        model.Answer = model.X!.Value + model.Y!.Value;
        model.HasAnswer = true;
        _logger.LogInformation(
            "Addition calculated: {X} + {Y} = {Answer}",
            model.X,
            model.Y,
            model.Answer);

        return View(model);
    }

    public IActionResult Privacy()
    {
        return View();
    }

    [ResponseCache(Duration = 0, Location = ResponseCacheLocation.None, NoStore = true)]
    public IActionResult Error()
    {
        return View(new ErrorViewModel { RequestId = Activity.Current?.Id ?? HttpContext.TraceIdentifier });
    }
}
